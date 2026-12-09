<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Services\Authorization\PermissionRegistry;
final class SyncEduvelisPermissions extends Command {
 protected $signature='eduvelis:permissions:sync';
 protected $description='Synchronise the permission registry without changing role assignments';
 public function handle(PermissionRegistry $registry): int {
  foreach($registry->sync() as $key=>$count)$this->line("$key: $count");
  return self::SUCCESS;
 }
}
