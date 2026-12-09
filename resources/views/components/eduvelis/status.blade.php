@props(['status'])
@php($tone = match($status) {'active','successful','paid','published'=>'success','suspended','pending','overdue'=>'warning','failed','cancelled'=>'danger',default=>'neutral'})
<span class="ev-status ev-status-{{ $tone }}">{{ ucfirst(str_replace('_',' ',$status)) }}</span>
