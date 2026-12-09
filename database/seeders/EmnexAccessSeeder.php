<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
final class EmnexAccessSeeder extends Seeder {
    public function run(): void {
        DB::table('platform_roles')->upsert([['code'=>'super_admin','name'=>'Super Administrator','created_at'=>now(),'updated_at'=>now()]],['code'],['name','updated_at']);
        DB::table('permissions')->upsert([['code'=>'admin.dashboard','name'=>'Access client administration dashboard','created_at'=>now(),'updated_at'=>now()]],['code'],['name','updated_at']);
    }
}
