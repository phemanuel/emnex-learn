<?php

namespace App\Services\Billing;

use App\Models\{Tenant, Subscription, User};
use App\Services\Audit\ActivityLogService;
use App\Services\Feature\CatalogService;
use Illuminate\Support\Facades\{DB, Hash};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class ClientProvisioning
{
    public function __construct(private SubscriptionQuote $quotes, private CatalogService $catalog, private ActivityLogService $audit) {}

    public function create(array $data): Tenant
    {
        // Share the catalogue locks used by price, feature and dependency writers.
        return $this->catalog->mutate(function () use ($data) {
            $quote = $this->quotes->calculate($data['features'], $data['cycle']);
            if (!hash_equals($quote['token'], $data['quote_token'])) {
                throw ValidationException::withMessages(['features'=>'The quote has changed. Review the updated prices before confirming.']);
            }
            if (DB::table('tenants')->where('slug', $data['slug'])->exists() || User::where('email', $data['admin_email'])->exists()) {
                throw ValidationException::withMessages(['admin_email'=>'The organisation slug or administrator email is already registered.']);
            }
            $tenant = new Tenant;
            $tenant->forceFill(['name'=>$data['name'], 'slug'=>$data['slug'], 'status'=>'active', 'timezone'=>$data['timezone'],
                'currency'=>'NGN', 'settings'=>['organisation_type'=>$data['organisation_type'], 'contact_email'=>$data['contact_email'], 'contact_phone'=>$data['contact_phone']??null, 'address'=>$data['address']??null]])->save();
            // Optional temporary password supplied only by the trusted provisioning controller.
            $user = new User;
            $user->forceFill(['name'=>$data['admin_name'], 'email'=>$data['admin_email'], 'status'=>'active', 'password'=>Hash::make($data['_temporary_password']??Str::random(48)), 'must_change_password'=>isset($data['_temporary_password'])])->save();
            $membership = $this->insert('tenant_memberships', ['tenant_id'=>$tenant->id,'user_id'=>$user->id,'status'=>'active','joined_at'=>now()]);
            $role = $this->insert('roles', ['tenant_id'=>$tenant->id,'code'=>'organisation_owner','name'=>'Organisation Owner','description'=>'Initial organisation administrator']);
            $permission = DB::table('permissions')->where('scope','tenant')->where('code','admin.dashboard')->where('is_implemented',true)->value('id');
            if (!$permission) throw new \LogicException('Synchronise the permission registry before provisioning clients.');
            $this->insert('role_permissions',['tenant_id'=>$tenant->id,'role_id'=>$role,'permission_id'=>$permission]);
            $this->insert('role_assignments',['tenant_id'=>$tenant->id,'membership_id'=>$membership,'role_id'=>$role]);
            $start = now()->startOfSecond();
            $end = $data['cycle']==='annual' ? $start->copy()->addYearNoOverflow() : $start->copy()->addMonthNoOverflow();
            $subscription = $this->insert('subscriptions',['tenant_id'=>$tenant->id,'status'=>'active','currency'=>'NGN','billing_cycle'=>$data['cycle'], 'starts_at'=>$start,'current_period_start'=>$start,'current_period_end'=>$end]);
            foreach ($quote['items'] as $item) {
                $id = $this->insert('subscription_items',['tenant_id'=>$tenant->id,'subscription_id'=>$subscription,'feature_id'=>$item['feature_id'],'feature_price_id'=>$item['price_id'],'feature_name'=>$item['name'],'recurring_minor'=>$item['recurring_minor'],'setup_minor'=>$item['setup_minor'],'quantity'=>1,'limits'=>json_encode(['unit'=>$item['unit'],'limit'=>$item['limit']], JSON_THROW_ON_ERROR),'starts_at'=>$start,'ends_at'=>$end]);
                $this->insert('tenant_features',['tenant_id'=>$tenant->id,'feature_id'=>$item['feature_id'],'subscription_item_id'=>$id,'is_enabled'=>true,'enabled_at'=>$start]);
            }
            $this->audit->record('clients','created','Organisation and owner account provisioned',$tenant,[],['name'=>$tenant->name,'slug'=>$tenant->slug,'owner_user_id'=>$user->id,'membership_id'=>$membership,'role_id'=>$role]);
            $this->audit->record('subscriptions','created','Initial subscription manually activated; payment not recorded',Subscription::findOrFail($subscription),[],['tenant_id'=>$tenant->id,'billing_cycle'=>$data['cycle'],'items'=>$quote['items'],'recurring_minor'=>$quote['recurring_minor'],'setup_minor'=>$quote['setup_minor'],'total_minor'=>$quote['total_minor']]);
            return $tenant;
        });
    }

    private function insert(string $table, array $values): int
    {
        return DB::table($table)->insertGetId($values+['created_at'=>now(),'updated_at'=>now()]);
    }

    public function update(Tenant $tenant, array $data): void
    {
        DB::transaction(function () use ($tenant,$data) {
            $tenant = Tenant::query()->lockForUpdate()->findOrFail($tenant->id);
            $old = $tenant->only(['name','timezone','settings']);
            $settings = array_merge($tenant->settings??[],array_intersect_key($data,array_flip(['organisation_type','contact_email','contact_phone','address'])));
            $tenant->forceFill(['name'=>$data['name'],'timezone'=>$data['timezone'],'settings'=>$settings])->save();
            $this->audit->record('clients','updated','Organisation information updated',$tenant,$old,$tenant->only(['name','timezone','settings']));
        },3);
    }

    public function status(Tenant $tenant, string $status): void
    {
        DB::transaction(function () use ($tenant,$status) {
            $tenant=Tenant::query()->lockForUpdate()->findOrFail($tenant->id);
            $old=$tenant->status;
            if ($old===$status) return;
            $tenant->forceFill(['status'=>$status])->save();
            $this->audit->record('clients','status_changed','Organisation status changed',$tenant,['status'=>$old],['status'=>$status]);
        },3);
    }

    public function cancel(Subscription $subscription): void
    {
        DB::transaction(function () use ($subscription) {
            $tenant=Tenant::query()->lockForUpdate()->findOrFail($subscription->tenant_id);
            $subscription=Subscription::query()->where('tenant_id',$tenant->id)->lockForUpdate()->findOrFail($subscription->id);
            if ($subscription->status!=='active') throw ValidationException::withMessages(['subscription'=>'Only active subscriptions can be cancelled.']);
            $subscription->forceFill(['status'=>'cancelled','cancelled_at'=>now()])->save();
            DB::table('tenant_features')->where('tenant_id',$tenant->id)->whereIn('subscription_item_id',DB::table('subscription_items')->where('tenant_id',$tenant->id)->where('subscription_id',$subscription->id)->select('id'))->update(['is_enabled'=>false,'disabled_at'=>now(),'updated_at'=>now()]);
            $this->audit->record('subscriptions','cancelled','Subscription cancelled; associated feature access disabled',$subscription,['status'=>'active'],['status'=>'cancelled','tenant_id'=>$tenant->id]);
        },3);
    }
}
