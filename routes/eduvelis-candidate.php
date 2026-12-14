<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Candidate\PortalController as P;
use App\Http\Middleware\{EnsureActiveAccount,EnsureCandidate};
Route::prefix('t/{tenantSlug}/candidate')->name('candidate.')->middleware(['auth',EnsureActiveAccount::class,'tenant',EnsureCandidate::class])->group(function(){
 Route::get('/',[P::class,'home'])->name('home');
 Route::get('cbt',[P::class,'cbt'])->name('cbt');
 Route::get('learning',[P::class,'learning'])->name('learning');
 Route::get('profile',[P::class,'profile'])->name('profile');
 Route::get('assessments/{exam}',[P::class,'details'])->whereNumber('exam')->name('details');
 Route::post('assessments/{exam}/start',[P::class,'start'])->whereNumber('exam')->middleware('throttle:10,1,eduvelis-candidate-start:')->name('start');
 Route::get('attempts/{attempt}',[P::class,'attempt'])->whereNumber('attempt')->name('attempt');
 Route::post('attempts/{attempt}/save',[P::class,'save'])->whereNumber('attempt')->middleware('throttle:120,1,eduvelis-candidate-save:')->name('save');
 Route::post('attempts/{attempt}/heartbeat',[P::class,'heartbeat'])->whereNumber('attempt')->middleware('throttle:30,1,eduvelis-candidate-heartbeat:')->name('heartbeat');
 Route::post('attempts/{attempt}/submit',[P::class,'submit'])->whereNumber('attempt')->middleware('throttle:10,1,eduvelis-candidate-submit:')->name('submit');
 Route::get('attempts/{attempt}/questions/{question}/image/{media}',[P::class,'image'])->whereNumber(['attempt','question','media'])->name('image');
});
