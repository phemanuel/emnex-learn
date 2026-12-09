<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientAdmin\QuestionBankController as Q;
use App\Http\Controllers\ClientAdmin\QuestionImportController as I;
use App\Http\Middleware\{ResolvePlatformTenant,EnsureModulePermission};
use App\Http\Controllers\SuperAdmin\QuestionDirectoryController;
$routes=function(){
 $permission=fn($code)=>EnsureModulePermission::class.':'.$code;
 Route::get('questions',[Q::class,'index'])->name('questions.index');
 Route::get('questions/directory/{kind}/{item}',[Q::class,'directory'])->whereIn('kind',['subjects','topics','banks'])->whereNumber('item')->name('questions.directory');
 Route::post('questions/manage/{kind}/{item}',[Q::class,'manage'])->whereIn('kind',['subjects','topics','banks','questions'])->whereNumber('item')->middleware('throttle:30,1')->name('questions.manage');
 Route::get('questions/taxonomy',[Q::class,'taxonomy'])->name('questions.taxonomy');
 Route::post('questions/taxonomy/{kind}',[Q::class,'taxonomySave'])->whereIn('kind',['subjects','topics','banks'])->middleware($permission('cbt.question_bank.create'))->name('questions.taxonomy.store');
 Route::put('questions/taxonomy/{kind}/{item}',[Q::class,'taxonomySave'])->whereIn('kind',['subjects','topics','banks'])->whereNumber('item')->middleware($permission('cbt.question_bank.edit'))->name('questions.taxonomy.update');
 Route::get('questions/create',[Q::class,'create'])->middleware($permission('cbt.question_bank.create'))->name('questions.create');
 Route::post('questions',[Q::class,'store'])->middleware($permission('cbt.question_bank.create'))->name('questions.store');
 Route::get('questions/export',[Q::class,'export'])->middleware($permission('cbt.question_bank.export'))->name('questions.export');
 Route::get('questions/attachments/{attachment}',[Q::class,'image'])->whereNumber('attachment')->name('questions.image');
 Route::prefix('questions/import')->middleware([$permission('cbt.question_bank.create'),$permission('cbt.question_import.import')])->group(function(){
  Route::get('/',[I::class,'index'])->name('questions.import');
  Route::get('template/{format}',[I::class,'template'])->whereIn('format',['csv','xlsx'])->name('questions.import.template');
  Route::post('preview',[I::class,'preview'])->middleware('throttle:20,1')->name('questions.import.preview');
  Route::post('confirm',[I::class,'confirm'])->middleware('throttle:20,1')->name('questions.import.confirm');
  Route::get('errors',[I::class,'errors'])->name('questions.import.errors');
 });
 Route::get('questions/{question}',[Q::class,'show'])->whereNumber('question')->name('questions.show');
 Route::get('questions/{question}/edit',[Q::class,'edit'])->whereNumber('question')->middleware($permission('cbt.question_bank.edit'))->name('questions.edit');
 Route::put('questions/{question}',[Q::class,'update'])->whereNumber('question')->middleware($permission('cbt.question_bank.edit'))->name('questions.update');
 Route::post('questions/{question}/duplicate',[Q::class,'duplicate'])->whereNumber('question')->middleware($permission('cbt.question_bank.create'))->name('questions.duplicate');
 Route::patch('questions/{question}/status',[Q::class,'status'])->whereNumber('question')->middleware($permission('cbt.question_bank.delete'))->name('questions.status');
};
$access=[EnsureModulePermission::class.':admin.dashboard',EnsureModulePermission::class.':cbt.question_bank.view'];
Route::prefix('t/{tenantSlug}/admin/cbt')->name('admin.cbt.')->middleware(['auth','tenant',...$access])->group($routes);
Route::prefix('super-admin/organisations/{tenantSlug}/cbt')->name('super-admin.operational.cbt.')->middleware(['auth',ResolvePlatformTenant::class,...$access])->group($routes);
Route::get('super-admin/questions',QuestionDirectoryController::class)->middleware(['auth','platform.permission:dashboard.view','platform.permission:oversight.view','platform.permission:oversight.questions_view'])->name('super-admin.questions.index');
