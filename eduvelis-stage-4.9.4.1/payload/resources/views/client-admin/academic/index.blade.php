@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title','Academic structure')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-questions.css') }}?v=4811">
<link rel="stylesheet" href="{{ asset('css/eduvelis-academic-config.css') }}?v=4811">
@endpush
@section('content')
<?php
$ctx=app(\App\Services\Tenancy\TenantContext::class);$url=fn($n,$p=[])=>route($ctx->routeName('admin.academic.'.$n),['tenantSlug'=>$ctx->tenant()->slug]+$p);$access=app(\App\Services\Authorization\ModuleAccess::class);
$labels=['faculties'=>'Faculties','departments'=>'Departments','programmes'=>$config->programme_label.'s','academic_levels'=>$config->level_label.'s','academic_sessions'=>'Academic sessions','academic_periods'=>'Academic periods ('.$config->period_label.'s)','subjects'=>$config->subject_label.' catalogue','programme_subjects'=>'Curriculum','candidate_academic_enrolments'=>'Candidate enrolments','candidate_subject_registrations'=>$config->subject_label.' registrations'];
$academic=app(\App\Services\Academic\AcademicStructure::class);foreach($academic::COMPONENTS as $component)if(!$academic->enabled($component))unset($labels[$component==='curriculum'?'programme_subjects':$component]);if(!$academic->enabled('curriculum'))unset($labels['candidate_subject_registrations']);if(!$academic->enabled('curriculum')&&!$academic->enabled('programmes')&&!$academic->enabled('academic_levels')&&!$academic->enabled('academic_sessions'))unset($labels['candidate_academic_enrolments']);if(!$access->allows('tenant.academic.enrol_view')){unset($labels['candidate_academic_enrolments'],$labels['candidate_subject_registrations']);}$labels[$kind]??=ucfirst(str_replace('_',' ',$kind));
$enrol=in_array($kind,['candidate_academic_enrolments','candidate_subject_registrations'],true);$can=$access->allows($enrol?'tenant.academic.enrol':'tenant.academic.manage');
$fields=match($kind){'subjects'=>['code'=>'Code','name'=>'Name'],'faculties','academic_levels'=>['code'=>'Code','name'=>'Name','status'=>'Status'],'departments'=>['code'=>'Code','name'=>'Name','faculty_id'=>'Faculty (optional)','status'=>'Status'],'programmes'=>['code'=>'Code','name'=>'Name','department_id'=>'Department (optional)','status'=>'Status'],'academic_sessions'=>['name'=>'Name','starts_on'=>'Starts','ends_on'=>'Ends','status'=>'Status'],'academic_periods'=>['academic_session_id'=>'Session','name'=>'Name','starts_on'=>'Starts','ends_on'=>'Ends'],'programme_subjects'=>['programme_id'=>$config->programme_label,'subject_id'=>$config->subject_label,'level_id'=>$config->level_label,'academic_session_id'=>'Academic session','academic_period_id'=>$config->period_label,'status'=>'Status'],'candidate_academic_enrolments'=>['candidate_number'=>'Candidate number','programme_id'=>$config->programme_label,'level_id'=>$config->level_label,'academic_session_id'=>'Session'],default=>['enrolment_id'=>'Enrolment','programme_subject_id'=>'Curriculum entry']};
$dimensionFields=['faculty_id'=>'faculties','department_id'=>'departments','programme_id'=>'programmes','level_id'=>'academic_levels','academic_session_id'=>'academic_sessions','academic_period_id'=>'academic_periods'];foreach($dimensionFields as $field=>$component)if(!$academic->enabled($component))unset($fields[$field]);if($kind==='programme_subjects'&&$academic->enabled('academic_periods'))unset($fields['academic_session_id']);
$editFields=$editing&&$enrol?['status'=>'Status']:($editing&&$kind==='subjects'?$fields+['status'=>'Status']:$fields);
$refs=['faculty_id'=>'faculties','department_id'=>'departments','programme_id'=>'programmes','level_id'=>'academic_levels','academic_session_id'=>'academic_sessions','academic_period_id'=>'academic_periods','subject_id'=>'subjects','programme_subject_id'=>'programme_subjects','enrolment_id'=>'candidate_academic_enrolments'];
$name=function($table,$id)use($options){$v=$options[$table]->firstWhere('id',$id);return $v?->name??($id?'#'.$id:'—');};
$optionLabel=function($table,$v)use($name){if(!$v)return '—';return match($table){'academic_periods'=>$name('academic_sessions',$v->academic_session_id).' / '.$v->name,'programme_subjects'=>$name('programmes',$v->programme_id).' / '.$name('academic_levels',$v->level_id).' / '.$name('subjects',$v->subject_id).' / '.$name('academic_periods',$v->academic_period_id).' / '.$name('academic_sessions',$v->academic_session_id),'candidate_academic_enrolments'=>'Candidate #'.$v->candidate_profile_id.' / '.$name('programmes',$v->programme_id).' / '.$name('academic_levels',$v->level_id).' / '.$name('academic_sessions',$v->academic_session_id),default=>($v->code??'').' '.$v->name};};
?>
@include('super-admin.catalog.feedback')
<div class="ev-page-heading"><div><h1>Academic structure</h1><p>Configure institution terminology, curricula and candidate academic records.</p></div></div>
<?php if($access->allows('tenant.academic.configure')) { ?>
<details class="qb-panel"><summary>Institution configuration</summary><form method="POST" action="{{ $url('configure') }}" class="ev-academic-config">
@csrf
<div class="ev-academic-config-fields">
<label>Structure<select name="structure" id="academic-structure-type"><?php foreach(['exam'=>'Examination centre','basic'=>'Primary / secondary','tertiary'=>'Tertiary institution','professional'=>'Professional training'] as $v=>$label) { ?><option value="{{ $v }}" {{ $config->structure===$v?'selected':'' }}>{{ $label }}</option><?php } ?></select></label>
<?php foreach(['subject_label','programme_label','level_label','period_label'] as $field) { ?><label>{{ ucfirst(str_replace('_',' ',$field)) }}<input required name="{{ $field }}" value="{{ $config->$field }}" maxlength="40"></label><?php } ?>
</div>
<input type="hidden" name="components_configured" value="1">
<fieldset class="ev-academic-components">
    <legend>Academic components</legend>
    <div class="ev-academic-components-header">
        <p>Choose only the structures your institution uses.</p>
        <button type="button" class="cat-secondary" id="academic-apply-preset">Apply selected institution preset</button>
    </div>
    <div class="ev-academic-components-grid">
        <?php foreach($academic::COMPONENTS as $component) { ?>
        <label class="ev-academic-component"><input type="checkbox" name="components[]" value="{{ $component }}" {{ $academic->enabled($component)?'checked':'' }}><span>{{ ucfirst(str_replace('_',' ',$component)) }}</span></label>
        <?php } ?>
    </div>
    <p class="ev-academic-config-note">Academic periods require academic sessions. Existing incompatible academic records prevent changes to preserve history.</p>
</fieldset>
<div class="ev-academic-config-actions"><button class="cat-primary">Save configuration</button></div>
<script>
(()=>{const presets={tertiary:['faculties','departments','programmes','academic_levels','academic_sessions','academic_periods','curriculum'],basic:['academic_levels','academic_sessions','academic_periods','curriculum'],professional:['programmes','curriculum'],exam:[]};document.getElementById('academic-apply-preset')?.addEventListener('click',()=>{const selected=presets[document.getElementById('academic-structure-type').value]||[];document.querySelectorAll('input[name="components[]"]').forEach(el=>el.checked=selected.includes(el.value));});})();
</script></form></details>
<?php } ?>
<?php if(isset($labels['candidate_academic_enrolments'])&&$access->allows('tenant.academic.enrol_view')) { ?><div class="qb-panel"><a class="cat-primary" href="{{ $url('enrolment.index') }}">Manage academic enrolments — individual and bulk</a></div><?php } ?>
<div class="qb-actions"><?php foreach($labels as $key=>$label) { ?><a class="{{ $kind===$key?'cat-primary':'cat-secondary' }}" href="{{ $url('index',['kind'=>$key]) }}">{{ $label }}</a><?php } ?></div>
<?php if($can) { ?>
<form class="qb-panel qb-grid" method="POST" action="{{ $editing?$url('update',['kind'=>$kind,'item'=>$editing->id]):$url('save',['kind'=>$kind]) }}">
<div><h2>{{ $editing?'Edit record #'.$editing->id:'Add record' }}</h2><?php if($editing) { ?><a class="ev-return-link cat-secondary" href="{{ $url('index',['kind'=>$kind]) }}">← Cancel edit</a><?php } ?></div>
@csrf
<?php if($editing) { ?>
@method('PUT')
<?php } ?>
<?php foreach($editFields as $field=>$label) { $current=old($field,$editing?->{$field}??''); ?><label>{{ $label }}
<?php if(isset($refs[$field])) { ?><select name="{{ $field }}" {{ in_array($field,['faculty_id','department_id'],true)?'':'required' }}><option value="">Select...</option><?php foreach($options[$refs[$field]] as $v) { ?><option value="{{ $v->id }}" {{ (string)$current===(string)$v->id?'selected':'' }}>{{ $optionLabel($refs[$field],$v) }}</option><?php } ?></select>
<?php } elseif($field==='status') { ?><select name="status"><option value="active" {{ $current==='active'?'selected':'' }}>Active</option><?php foreach($kind==='academic_sessions'?['draft','closed']:['inactive'] as $v) { ?><option value="{{ $v }}" {{ $current===$v?'selected':'' }}>{{ ucfirst($v) }}</option><?php } ?></select>
<?php } else { ?><input name="{{ $field }}" type="{{ in_array($field,['starts_on','ends_on'],true)?'date':'text' }}" value="{{ $current }}" required><?php } ?></label><?php } ?>
<div><button class="cat-primary">{{ $editing?'Save changes':'Create record' }}</button><p>{{ $editing&&$enrol?'Academic history is retained; only status can change.':'Use Edit to correct existing records without creating duplicates.' }}</p></div>
</form>
<?php } ?>
<?php if($enrol && $access->allows('tenant.academic.enrol')) { ?>
<div class="qb-panel"><h2>Bulk academic enrolment / registration</h2><p>Register existing candidates by candidate number. Fill programme, level and session only when enabled in Institution configuration; leave disabled columns blank. For enrolment only, leave Academic Period Name and Subject Code blank. For course registration enter Subject Code and, if periods are enabled, the exact period name in the selected session.</p><a class="cat-secondary" href="{{ $url('template') }}">Download CSV template</a><form method="POST" enctype="multipart/form-data" action="{{ $url('preview') }}">
@csrf
<input type="file" name="file" accept=".csv,.xlsx" required><button class="cat-primary">Validate and preview</button></form></div>
<?php } ?>
<div class="qb-panel qb-table"><h2>{{ $labels[$kind] }}</h2>
<?php if(!$enrol&&$kind!=='programme_subjects') { ?><form method="GET"><input type="hidden" name="kind" value="{{ $kind }}"><input name="q" value="{{ request('q') }}" placeholder="Search by name"><button class="cat-secondary">Search</button></form><?php } ?>
<table class="client-table"><thead><tr><th>ID</th><?php foreach($fields as $field=>$label) { ?><th>{{ $label }}</th><?php } ?><?php if($enrol) { ?><th>Status</th><?php } ?><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $row) { ?><tr><td>{{ $row->id }}</td><?php foreach($fields as $field=>$label) { ?><td><?php if($field==='candidate_number') { ?>{{ app(\App\Services\Academic\AcademicStructure::class)->row('candidate_profiles',$row->candidate_profile_id)->candidate_number }}<?php } elseif(isset($refs[$field])&&isset($row->$field)) { ?>{{ $optionLabel($refs[$field],$options[$refs[$field]]->firstWhere('id',$row->$field)) }}<?php } else { ?>{{ $row->$field??'—' }}<?php } ?></td><?php } ?>
<?php if($enrol) { ?><td>{{ $row->status }}</td><?php } ?><td><?php if($can) { ?><a class="cat-secondary" href="{{ $kind==='candidate_academic_enrolments'?$url('enrolment.index',['detail'=>$row->id]):$url('index',['kind'=>$kind,'edit'=>$row->id]) }}">Edit</a><?php } else { ?>—<?php } ?></td></tr><?php } ?>
<?php if($rows->isEmpty()) { ?><tr><td colspan="10">No records yet.</td></tr><?php } ?>
</tbody></table></div>
@include('super-admin.catalog.pagination',['pages'=>$rows])
@endsection
