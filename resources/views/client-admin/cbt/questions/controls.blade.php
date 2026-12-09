<details><summary>More actions</summary>
<?php if($can('lock')) { ?>
<form method="POST" action="{{ $url('manage',['kind'=>$targetKind,'item'=>$targetId]) }}">
@csrf
<button class="cat-secondary" name="action" value="{{ $target->is_locked?'unlock':'lock' }}">{{ $target->is_locked?'Unlock':'Lock' }}</button></form><?php } ?>
<?php if($can('availability')) { ?><form method="POST" action="{{ $url('manage',['kind'=>$targetKind,'item'=>$targetId]) }}">
@csrf
<button class="cat-secondary" name="action" value="{{ $target->is_enabled&&($target->status??'active')!=='inactive'?'disable':'enable' }}">{{ $target->is_enabled&&($target->status??'active')!=='inactive'?'Disable':'Enable' }}</button></form><form method="POST" action="{{ $url('manage',['kind'=>$targetKind,'item'=>$targetId]) }}">
@csrf
<label>Access mode<select name="mode"><?php foreach(['exam','practice','both'] as $mode) { ?><option value="{{ $mode }}" {{ $target->access_mode===$mode?'selected':'' }}>{{ ucfirst($mode) }}</option><?php } ?></select></label><button class="cat-secondary" name="action" value="mode">Save access</button></form><?php } ?>
<?php if($can('purge')) { ?><form method="POST" action="{{ $url('manage',['kind'=>$targetKind,'item'=>$targetId]) }}">
@csrf
<label>Type DELETE to confirm<input name="confirm" required autocomplete="off"></label><button class="cat-secondary" name="action" value="purge">Delete eligible questions</button><?php if($targetKind!=='questions') { ?><button class="cat-secondary" name="action" value="delete_group">Delete empty classification</button><?php } ?></form><?php } ?>
</details>
