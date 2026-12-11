<?php
namespace App\Services\Support;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
final class InstitutionBranding
{
    public const KEY='document_branding';
    public function metadata(int $tenant):array { $v=DB::table('tenant_settings')->where('tenant_id',$tenant)->where('key',self::KEY)->value('value');return is_string($v)?(json_decode($v,true)?:[]):[]; }
    public function dataUri(int $tenant):?string { $m=$this->metadata($tenant);$path=$m['path']??'';$mime=$m['mime']??'';if(!preg_match('#^institution-logos/'.preg_quote((string)$tenant,'#').'/[a-f0-9-]+\.(png|jpg|webp)$#D',$path)||!in_array($mime,['image/png','image/jpeg','image/webp'],true))return null;$disk=Storage::disk('local');if(!$disk->exists($path)||$disk->size($path)>2097152)return null;try{$bytes=$disk->get($path);return is_string($bytes)&&$bytes!==''?'data:'.$mime.';base64,'.base64_encode($bytes):null;}catch(\Throwable $e){report($e);return null;} }
}
