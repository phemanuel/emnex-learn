<section class="cp-card" aria-labelledby="student-performance-heading">
    <h2 id="student-performance-heading">My performance</h2>
    <p>Released {{ $mode==='practice'?'practice test':'examination' }} results only. Every released attempt counts, including retakes; averages give each attempt equal weight. Withheld and pending results are excluded.</p>
    @php($percent=fn($v)=>$v===null?'Not available':number_format($v,1).'%')
    <dl class="ev-metric-grid">
        <div><dt>Released attempts</dt><dd>{{ $performance['total'] }}</dd></div>
        <div><dt>Average score</dt><dd>{{ $percent($performance['average']) }}</dd></div>
        <div><dt>Highest score</dt><dd>{{ $percent($performance['best']) }}</dd></div>
        <div><dt>Passed attempts</dt><dd>{{ $performance['passed'] }}</dd></div>
        <div><dt>Pass rate</dt><dd>{{ $percent($performance['pass_rate']) }}</dd></div>
    </dl>
    @if($performance['total']===0)
        <p>No released scores are available in this assessment category yet.</p>
    @else
        <details>
            <summary>Recent performance (up to 10 released attempts)</summary>
            <p>Oldest to newest within the recent results. Different assessments may have different difficulty and pass requirements.</p>
            @foreach($performance['recent'] as $point)
                <div style="margin:12px 0">
                    <p><a href="{{ $url('show',['mode'=>$mode,'attempt'=>$point['id']]) }}">{{ $point['title'] }} — Attempt {{ $point['attempt'] }}</a> · {{ $local($point['submitted']) }} · <strong>{{ $percent($point['percentage']) }}</strong></p>
                    <meter min="0" max="100" value="{{ max(0,min(100,$point['percentage'])) }}" aria-label="{{ $point['title'] }} score percentage" style="width:100%;height:18px;accent-color:#3730a3"></meter>
                </div>
            @endforeach
        </details>
    @endif
</section>
