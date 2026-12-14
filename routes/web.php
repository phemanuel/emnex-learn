<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkspaceController;
Route::redirect('/','/workspaces')->name('frontend.home');
Route::get('/workspaces',[WorkspaceController::class,'index'])->middleware('auth')->name('workspace.index');
foreach (['auth','super-admin','client-admin','cbt','elearning','candidate','student','instructor','commerce','certification','storefront','community'] as $file) {
    require __DIR__."/{$file}.php";
}
require __DIR__.'/eduvelis-questions.php';
require __DIR__.'/eduvelis-academic.php';
require __DIR__.'/eduvelis-exams.php';
require __DIR__.'/eduvelis-practice.php';
require __DIR__.'/eduvelis-candidate.php';
// Webhooks will be registered separately with signature verification when implemented.

require __DIR__.'/eduvelis-results.php';
require __DIR__.'/eduvelis-branding.php';
require __DIR__.'/eduvelis-monitoring.php';
require __DIR__.'/eduvelis-centres.php';
require __DIR__.'/eduvelis-duty-monitoring.php';

require __DIR__.'/eduvelis-attendance.php';

require __DIR__.'/eduvelis-incidents.php';
