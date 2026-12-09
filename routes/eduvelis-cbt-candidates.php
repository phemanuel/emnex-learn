<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientAdmin\CandidateController as C;
use App\Http\Controllers\ClientAdmin\CandidateImportController as I;
Route::prefix('t/{tenantSlug}/admin/cbt')->name('admin.cbt.')->middleware(['auth','tenant','permission:admin.dashboard','permission:cbt.candidates.view'])->group(function(){
 Route::get('candidates',[C::class,'index'])->name('candidates.index');
 Route::middleware('permission:cbt.candidates.import')->group(function(){
  Route::get('candidates/import',[I::class,'index'])->name('candidates.import');
  Route::get('candidates/import/template/{format}',[I::class,'template'])->whereIn('format',['csv','xlsx'])->name('candidates.import.template');
  Route::post('candidates/import/preview',[I::class,'preview'])->name('candidates.import.preview');
  Route::post('candidates/import/confirm',[I::class,'confirm'])->name('candidates.import.confirm');
  Route::get('candidates/import/errors',[I::class,'errors'])->name('candidates.import.errors');
 });
 Route::post('candidates/bulk',[I::class,'bulk'])->name('candidates.bulk');
 Route::get('candidates/create',[C::class,'create'])->middleware('permission:cbt.candidates.create')->name('candidates.create');
 Route::post('candidates',[C::class,'store'])->middleware('permission:cbt.candidates.create')->name('candidates.store');
 Route::get('candidates/export',[C::class,'export'])->middleware('permission:cbt.candidates.export')->name('candidates.export');
 Route::get('candidates/{candidate}/edit',[C::class,'edit'])->whereNumber('candidate')->middleware('permission:cbt.candidates.edit')->name('candidates.edit');
 Route::put('candidates/{candidate}',[C::class,'update'])->whereNumber('candidate')->middleware('permission:cbt.candidates.edit')->name('candidates.update');
 Route::patch('candidates/{candidate}/status',[C::class,'status'])->whereNumber('candidate')->middleware('permission:cbt.candidates.deactivate')->name('candidates.status');
 Route::get('groups',[C::class,'groups'])->middleware('permission:cbt.candidates.groups_manage')->name('groups.index');
 Route::post('groups',[C::class,'storeGroup'])->middleware('permission:cbt.candidates.groups_manage')->name('groups.store');
 Route::get('groups/{group}',[C::class,'group'])->whereNumber('group')->middleware('permission:cbt.candidates.groups_manage')->name('groups.show');
 Route::put('groups/{group}',[C::class,'updateGroup'])->whereNumber('group')->middleware('permission:cbt.candidates.groups_manage')->name('groups.update');
 Route::put('groups/{group}/members',[C::class,'members'])->whereNumber('group')->middleware('permission:cbt.candidates.groups_manage')->name('groups.members');
});
