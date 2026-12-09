<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\DashboardController;
Route::get('/super-admin/dashboard',DashboardController::class)->middleware(['auth','platform.permission:dashboard.view'])->name('super-admin.dashboard');
require __DIR__.'/eduvelis-catalog.php';

require __DIR__.'/eduvelis-access.php';

require __DIR__.'/eduvelis-clients.php';

require __DIR__.'/eduvelis-lifecycle.php';

require __DIR__.'/eduvelis-platform.php';

require __DIR__.'/eduvelis-operational.php';
