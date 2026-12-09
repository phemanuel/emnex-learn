<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Services\Authorization\PermissionRegistry;
class EduvelisPermissionSeeder extends Seeder {
 public function run(): void {app(PermissionRegistry::class)->sync();}
}
