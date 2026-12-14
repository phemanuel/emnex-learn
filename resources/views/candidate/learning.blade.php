@extends('layouts.eduvelis-candidate')
@section('content')
<?php $slug=request()->route('tenantSlug'); ?>
<a class="ev-return-link cp-back" href="{{ route('candidate.home',['tenantSlug'=>$slug]) }}">← Student home</a>
<section class="sp-hero sp-hero-learning"><div class="sp-hero-copy"><span class="sp-eyebrow">E-LEARNING WORKSPACE</span><h1>Learn at your own pace.</h1><p>Your institution’s courses, lessons and learning resources will appear here when the learning module is ready.</p></div><div class="sp-hero-art" aria-hidden="true"><div class="sp-art-tile"><x-eduvelis.icon name="book"/></div></div></section>
<div class="cp-card sp-empty"><span class="sp-support-icon"><x-eduvelis.icon name="book"/></span><h2>E-learning is not available yet</h2><p>{{ $learning?'Your institution has e-learning access configured, but course delivery is still under development.':'Course delivery is still under development and e-learning access has not been enabled for your institution.' }}</p><p>Contact your institution for information about when online learning will be available.</p><a class="ev-return-link cp-button" href="{{ route('candidate.home',['tenantSlug'=>$slug]) }}">← Return to student home</a></div>
@include('components.eduvelis.module-guide')
@endsection
