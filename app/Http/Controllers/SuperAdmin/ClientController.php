<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\{Tenant, Subscription};
use App\Services\Billing\{ClientProvisioning, SubscriptionQuote};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

final class ClientController extends Controller
{
    public function __construct(private ClientProvisioning $clients, private SubscriptionQuote $quotes) {}

    public function index(Request $request)
    {
        $filters=$request->validate(['q'=>'nullable|string|max:150','status'=>'nullable|in:active,suspended,inactive']);
        $rows=Tenant::query()->when($filters['q']??null,fn($q,$s)=>$q->where(fn($q)=>$q->where('name','like',"%$s%")->orWhere('slug','like',"%$s%")))
            ->when($filters['status']??null,fn($q,$s)=>$q->where('status',$s))->withCount('tenantMemberships')->orderByDesc('id')->paginate(20)->withQueryString();
        return view('super-admin.clients.index',compact('rows','filters'));
    }

    public function create()
    {
        $groups=DB::table('features as f')->join('modules as m','m.id','=','f.module_id')->where('f.is_active',true)->where('m.is_active',true)
            ->select('f.id','f.code','f.name','f.description','f.is_required','m.name as module')->orderBy('m.sort_order')->orderBy('f.sort_order')->orderBy('f.id')->get()->groupBy('module');
        return view('super-admin.clients.create',compact('groups'));
    }

    private function selectionRules(): array
    {
        return ['cycle'=>'required|in:monthly,annual','features'=>'required|array|min:1|max:500','features.*'=>'required|integer|distinct|exists:features,id'];
    }

    public function quote(Request $request)
    {
        $data=$request->validate($this->selectionRules());
        $quote=$this->quotes->calculate($data['features'],$data['cycle']);
        foreach (['recurring_minor','setup_minor','total_minor'] as $key) $quote[$key]=(string)$quote[$key];
        foreach ($quote['items'] as &$item) foreach (['recurring_minor','setup_minor'] as $key) $item[$key]=(string)$item[$key];
        unset($item);
        return response()->json($quote)->header('Cache-Control','no-store');
    }

    private function organisationRules(): array
    {
        return ['name'=>'required|string|max:150','organisation_type'=>'required|in:school,academy,university,training_centre,company,other','timezone'=>'required|timezone','contact_email'=>'required|email|max:255','contact_phone'=>'nullable|string|max:40','address'=>'nullable|string|max:500'];
    }

    public function store(Request $request)
    {
        $data=$request->validate($this->organisationRules()+$this->selectionRules()+[
            'slug'=>['required','string','max:80','regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/','unique:tenants,slug'],
            'admin_name'=>'required|string|max:150','admin_email'=>['required','email','max:255',Rule::unique('users','email')],
            'quote_token'=>'required|string|size:64','confirm_activation'=>'accepted','generate_temporary'=>'sometimes|boolean']);
        $temporary=!empty($data['generate_temporary'])?app(\App\Services\Authorization\PasswordManagementService::class)->generate():null;
        if($temporary!==null)$data['_temporary_password']=$temporary;
        $tenant=$this->clients->create($data);
        if($temporary!==null){$target=\App\Models\User::where('email',$data['admin_email'])->firstOrFail();$back=route('super-admin.clients.show',$tenant);return response()->view('auth.temporary-password',compact('target','back','temporary'))->header('Cache-Control','no-store, private')->header('Referrer-Policy','no-referrer');}
        return redirect()->route('super-admin.clients.show',$tenant)->with('success','Client created. Ask the administrator to use Forgot password to set their password. No payment has been recorded.');
    }

    public function show(Tenant $tenant)
    {
        $members=\App\Services\Authorization\AdministrativeDirectory::memberships(DB::table('tenant_memberships as tm'))->join('users as u','u.id','=','tm.user_id')->where('tm.tenant_id',$tenant->id)->select('u.name','u.email','tm.status')->orderBy('u.name')->paginate(20,['*'],'members');
        $access=app(\App\Services\Authorization\AccessService::class);
        $subscriptions=$access->platform(auth()->user(),'subscriptions.view')?Subscription::forTenant($tenant->id)->orderByDesc('id')->paginate(20,['*'],'subscriptions'):null;
        $owners=DB::table('tenant_memberships as tm')->join('users as u','u.id','=','tm.user_id')->join('role_assignments as a',function($j){$j->on('a.membership_id','=','tm.id')->on('a.tenant_id','=','tm.tenant_id');})->join('roles as r',function($j){$j->on('r.id','=','a.role_id')->on('r.tenant_id','=','a.tenant_id');})->where('tm.tenant_id',$tenant->id)->where('r.code','organisation_owner')->select('tm.id as membership_id','u.id as user_id','u.name','u.email')->distinct()->get();
        return view('super-admin.clients.show',compact('tenant','members','subscriptions','owners'));
    }

    public function edit(Tenant $tenant) { return view('super-admin.clients.edit',compact('tenant')); }
    public function update(Request $request,Tenant $tenant)
    {
        $this->clients->update($tenant,$request->validate($this->organisationRules()));
        return redirect()->route('super-admin.clients.show',$tenant)->with('success','Client updated.');
    }
    public function status(Request $request,Tenant $tenant)
    {
        $data=$request->validate(['status'=>'required|in:active,suspended','confirm'=>'accepted']);
        $this->clients->status($tenant,$data['status']);
        return back()->with('success','Client status updated.');
    }
    public function subscriptions(Request $request)
    {
        $filters=$request->validate(['status'=>'nullable|in:active,cancelled,expired,draft,superseded']);
        $rows=Subscription::query()->with('tenant')->when($filters['status']??null,function($q,$s){
            if($s==='expired') return $q->where(fn($q)=>$q->where('status','expired')->orWhere(fn($q)=>$q->where('status','active')->where('current_period_end','<=',now())));
            if($s==='active') return $q->where('status','active')->where('current_period_end','>',now());
            return $q->where('status',$s);
        })->orderByDesc('id')->paginate(20)->withQueryString();
        return view('super-admin.clients.subscriptions',compact('rows','filters'));
    }
    public function subscription(Subscription $subscription)
    {
        $subscription->load('tenant');
        $items=$subscription->subscriptionItems()->where('tenant_id',$subscription->tenant_id)->orderBy('feature_name')->get();
        return view('super-admin.clients.subscription',compact('subscription','items'));
    }
    public function cancel(Request $request,Subscription $subscription)
    {
        $request->validate(['confirm'=>'accepted']);
        $this->clients->cancel($subscription);
        return back()->with('success','Subscription cancelled. Feature access has been disabled.');
    }
}
