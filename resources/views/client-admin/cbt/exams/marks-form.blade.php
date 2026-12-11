<?php $sameAllocation=old('action')==='marks'&&old('kind')===$allocationKind&&(int)old('section')===(int)$s->id&&($allocation===null||(int)old('item')===(int)$allocation->id); ?>
<form method="POST" action="{{ $actionUrl }}" class="ex-form ex-mark-form">
@csrf
<input type="hidden" name="bank" value="{{ $filters['bank']??'' }}"><input type="hidden" name="search" value="{{ $filters['search']??'' }}">
<input type="hidden" name="action" value="marks"><input type="hidden" name="section" value="{{ $s->id }}"><input type="hidden" name="kind" value="{{ $allocationKind }}">
<?php if($allocation!==null) { ?><input type="hidden" name="item" value="{{ $allocation->id }}"><?php } ?>
<label>Marks per question<input type="number" name="marks" min="0.0001" max="10000" step="0.0001" required value="{{ $sameAllocation?old('marks'):($allocation?->marks??'') }}"></label>
<?php if($allocationKind==='all_manual') { ?><input type="hidden" name="keep_penalty" value="1"><?php } else { ?><label>Incorrect answer deduction (optional)<input type="number" name="negative_marks" min="0" max="10000" step="0.0001" value="{{ $sameAllocation?old('negative_marks'):$allocation->negative_marks }}" placeholder="Inherit question setting"></label><small class="ex-mark-note">Blank inherits, 0 disables this deduction. {{ $negative?'Negative marking is enabled.':'Negative marking is disabled; this value is saved but ignored.' }}</small><?php } ?>
<button type="submit" class="ex-btn">{{ $allocationKind==='all_manual'?'Apply to all manual questions':'Save allocation' }}</button>
</form>
