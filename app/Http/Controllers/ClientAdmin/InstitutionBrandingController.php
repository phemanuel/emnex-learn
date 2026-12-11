<?php
namespace App\Http\Controllers\ClientAdmin;
use App\Http\Controllers\Controller;
use App\Services\Tenancy\TenantContext;
use App\Services\Support\InstitutionBranding;
use App\Services\Audit\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
final class InstitutionBrandingController extends Controller
{
    public function __construct(private TenantContext $ctx,private InstitutionBranding $branding,private ActivityLogService $audit){}
    public function edit(){ $tenant=$this->ctx->tenant();$logo=$this->branding->dataUri((int)$tenant->id);return response()->view('client-admin.branding',compact('tenant','logo'))->header('Cache-Control','private, no-store'); }
    public function update(Request $request){
        $data=$request->validate(['operation'=>'required|in:upload,remove','logo'=>'required_if:operation,upload|nullable|file|image|mimes:png,jpg,jpeg,webp|max:2048|dimensions:max_width=2000,max_height=2000']);
        $tenant=(int)$this->ctx->tenant()->id;$new=[];$disk=Storage::disk('local');
        if($data['operation']==='upload'){$file=$request->file('logo');$mime=$file->getMimeType();$ext=match($mime){'image/png'=>'png','image/jpeg'=>'jpg','image/webp'=>'webp',default=>abort(422,'Choose a PNG, JPEG or WebP logo.')};$path='institution-logos/'.$tenant.'/'.Str::uuid().'.'.$ext;abort_unless($disk->putFileAs(dirname($path),$file,basename($path)),500,'Logo could not be stored. Contact your administrator.');$new=['path'=>$path,'mime'=>$mime];}
        try{$old=DB::transaction(function()use($tenant,$new){DB::table('tenants')->where('id',$tenant)->lockForUpdate()->firstOrFail();$old=$this->branding->metadata($tenant);$q=DB::table('tenant_settings')->where('tenant_id',$tenant)->where('key',InstitutionBranding::KEY);$values=['value'=>json_encode($new,JSON_THROW_ON_ERROR),'updated_at'=>now()];if($q->exists())$q->update($values);else DB::table('tenant_settings')->insert($values+['tenant_id'=>$tenant,'key'=>InstitutionBranding::KEY,'created_at'=>now()]);$this->audit->record('branding','document_logo_changed','Institution document logo updated',oldValues:['has_logo'=>!empty($old)],newValues:['has_logo'=>!empty($new)]);return $old;},3);}catch(\Throwable $e){if(isset($new['path']))$disk->delete($new['path']);throw $e;}
        if(isset($old['path'])&&preg_match('#^institution-logos/'.$tenant.'/[a-f0-9-]+\.(png|jpg|webp)$#D',$old['path']))$disk->delete($old['path']);
        return redirect()->route($this->ctx->routeName('admin.branding.edit'),['tenantSlug'=>$this->ctx->tenant()->slug])->with('success',$new?'Institution logo saved. New document views use it automatically.':'Institution logo removed. Documents now display the institution name only.');
    }
}
