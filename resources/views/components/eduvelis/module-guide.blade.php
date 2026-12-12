<?php
$guide=app(\App\Services\Support\ModuleGuide::class)->current(request()->route()?->getName(), is_string(request()->query('kind')) ? request()->query('kind') : null);
$videos=array_merge([['file'=>$guide['video']??null,'label'=>$guide['video_label']??'Video walkthrough']],$guide['extra_videos']??[]);
?>
<link rel="stylesheet" href="{{ asset('css/eduvelis-guides.css') }}?v=4811">
<details class="ev-module-guide" id="ev-module-guide">
<summary><span class="ev-guide-icon" aria-hidden="true">?</span> Help &amp; User Guide <span class="ev-guide-context">{{ $guide['title'] }}</span></summary>
<div class="ev-guide-body">
<h2>{{ $guide['title'] }}</h2><p>{{ $guide['scope']??'Workspace help' }}</p>
<h3>Step-by-step instructions</h3>
<?php if(is_array($guide['steps'])) { ?>
<ol><?php foreach($guide['steps'] as $step) { ?><li>{{ $step }}</li><?php } ?></ol>
<?php } else { ?><p>{{ $guide['steps'] }}</p><?php } ?>
<?php if(!empty($guide['example'])) { ?><h3>Worked example</h3><p>{{ $guide['example'] }}</p><?php } ?>
<h3>Important notes</h3><p>{{ $guide['notes'] }}</p>
<?php if(!empty($guide['troubleshooting'])) { ?><h3>Troubleshooting</h3><p>{{ $guide['troubleshooting'] }}</p><?php } ?>
<?php foreach($videos as $tutorial) { $file=$tutorial['file']??null; if(is_string($file)&&preg_match('/^[a-zA-Z0-9_-]+\.mp4$/D',$file)&&is_file(public_path('guides/videos/'.$file))) { ?>
<details class="ev-guide-video"><summary>{{ $tutorial['label'] }}</summary><p>Silent illustrated tutorial. The written steps above provide the equivalent instructions.</p><video controls preload="none" playsinline src="{{ asset('guides/videos/'.$file) }}">Your browser does not support video playback.</video></details>
<?php } } ?>
</div>
</details>
