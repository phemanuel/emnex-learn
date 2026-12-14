@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title','Examination attendance')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-centres.css') }}?v=493">
<link rel="stylesheet" href="{{ asset('css/eduvelis-exams.css') }}?v=493">
@endpush
@section('content')
<?php
$ctx=app(\App\Services\Tenancy\TenantContext::class);
$local=fn($v)=>$v?\Carbon\CarbonImmutable::parse($v,'UTC')->setTimezone($ctx->tenant()->timezone??'UTC')->format('d M Y H:i:s T'):'—';
$states=\App\Services\Cbt\ExamAttendance::STATES;
$allowed=fn($old,$new)=>\App\Services\Cbt\ExamAttendance::changeAllowed($old,$new,$window,$permissions);
$canWrite=($permissions['record']||$permissions['correct'])&&($window['present']||$window['absent']||($window['historical']&&$permissions['correct']));
?>
@include('client-admin.cbt.exams.feedback')
<div class="ev-centres">
<header><a class="ev-return-link" href="{{ $urls['back'] }}">← Back to examination roster</a><h1>Examination attendance</h1><p>{{ $schedule->code }} — {{ $schedule->title }} · {{ $coverage }}</p><p>{{ $local($schedule->opens_at) }} to {{ $local($schedule->closes_at) }}</p></header>
<section class="centre-panel"><h2>Attendance overview</h2><div class="centre-stats">
<?php foreach(['assigned'=>'Assigned','present'=>'Present','absent'=>'Absent','pending'=>'Not recorded'] as $key=>$label){ ?><div><span>{{ $label }}</span><strong>{{ $summary[$key] }}</strong></div><?php } ?>
</div><p>Attendance is separate from examination attempts. It does not control examination access or results. Totals cover the entire assigned roster, not just the current search.</p>
<?php if($permissions['export']){ ?><div class="centre-row"><a class="centre-button centre-secondary" href="{{ $urls['print'] }}">Print attendance / Save as PDF</a><a class="centre-button centre-secondary" href="{{ $urls['csv'] }}">Download CSV</a></div><p>Reports include the full authorised roster, regardless of filters.</p><?php } ?>
</section>
<section class="centre-panel"><h2>Candidate attendance — {{ $rows->total() }} matching</h2>
<form class="centre-row" method="get" action="{{ $urls['index'] }}"><label>Candidate name or number<input name="q" maxlength="100" value="{{ $d['q']??'' }}"></label><label>Attendance status<select name="status"><option value="">All statuses</option><?php foreach($states as $k=>$label){ ?><option value="{{ $k }}" {{ ($d['status']??'')===$k?'selected':'' }}>{{ $label }}</option><?php } ?></select></label><button class="centre-button centre-secondary">Find candidates</button><a href="{{ $urls['index'] }}">Clear filters / Refresh</a></form>
<p class="centre-note">Present can be recorded from 60 minutes before opening. Absent can be recorded from opening. After closing, only authorised corrections are allowed, and retrospective presence does not invent an arrival time. Every change requires a reason.</p>
<?php if(!$canWrite){ ?><p>Attendance is currently read-only for your role or examination window.</p><?php } ?>
<?php if($canWrite){ ?>
<form method="post" action="{{ $urls['save'] }}" id="ev-attendance-form" onsubmit="return window.EduvelisDialog ? window.EduvelisDialog.confirmSubmit(event,'Apply this attendance status to the selected candidates? All changes are audited.',{title:'Confirm attendance',confirmLabel:'Save attendance'}) : false">
@csrf
<input type="hidden" name="q" value="{{ $d['q']??'' }}"><input type="hidden" name="filter_status" value="{{ $d['status']??'' }}"><input type="hidden" name="page" value="{{ $rows->currentPage() }}">
<div class="centre-grid"><label>Set selected candidates to<select name="status" required id="ev-attendance-status"><option value="">Choose status</option><?php foreach($states as $key=>$label){if(!collect(array_keys($states))->contains(fn($old)=>$allowed($old,$key)))continue; ?><option value="{{ $key }}">{{ $label }}</option><?php } ?></select></label><label>Reason<input required name="reason" maxlength="1000" value="{{ old('reason') }}" placeholder="e.g. Identity and physical presence verified"></label><button type="submit" class="centre-button">Save selected attendance</button></div>
<p>Choose a status first, then select eligible candidates. Select page only selects eligible rows on this page.</p>
<?php } ?>
<div class="centre-scroll"><table><thead><tr><?php if($canWrite){ ?><th><label class="centre-select-all"><input type="checkbox" id="ev-attendance-all" disabled> Select page</label></th><?php } ?><th>Candidate</th><th>Number</th><th>Centre / hall</th><th>Attendance</th><th>Check-in</th><th>Last recorded</th><th>Recorded by</th></tr></thead><tbody>
<?php foreach($rows as $r){$status=$r->attendance_status??'pending';$options=array_values(array_filter(array_keys($states),fn($new)=>$allowed($status,$new))); ?><tr>
<?php if($canWrite){ ?><td><input type="hidden" name="versions[{{ $r->id }}]" value="{{ $r->revision??0 }}"><input type="checkbox" name="assignments[]" value="{{ $r->id }}" data-attendance-options="{{ implode(',', $options) }}" aria-label="Select {{ $r->candidate_number }}" disabled></td><?php } ?>
<td>{{ $r->name }}</td><td>{{ $r->candidate_number }}</td><td>{{ $r->centre_name?($r->centre_name.' / '.$r->hall_name):'Unallocated' }}</td><td><span class="centre-status {{ $status==='present'?'centre-active':($status==='absent'?'centre-inactive':'') }}">{{ $states[$status] }}</span></td><td>{{ $local($r->checked_in_at) }}</td><td>{{ $local($r->recorded_at) }}</td><td>{{ $r->recorded_by??'—' }}</td></tr><?php } ?>
</tbody></table></div><?php if($rows->isEmpty()){ ?><p>No matching candidates.</p><?php } ?>
<?php if($canWrite){ ?></form><?php } ?>{{ $rows->links() }}</section>
</div>
<script src="{{ asset('js/eduvelis-attendance.js') }}?v=493" defer></script>
@endsection
