<?php
namespace App\Services\Cbt;
use Illuminate\Database\Query\Builder;

/** Only released submitted results, within the caller's candidate and mode scope. */
final class StudentPerformance
{
    public static function forCandidate(Builder $candidateRows): array
    {
        $released=(clone $candidateRows)->where('a.status','submitted')
            ->whereIn('r.status',['graded','published'])->whereNotNull('r.published_at')
            ->whereNotNull('r.percentage');
        $summary=(clone $released)->select([])->selectRaw('COUNT(*) as total, AVG(r.percentage) as average, MAX(r.percentage) as best, SUM(CASE WHEN r.passed = 1 THEN 1 ELSE 0 END) as passed')->first();
        $recent=(clone $released)->select('a.id','a.attempt_number','a.submitted_at','e.title','r.percentage')
            ->orderByDesc('a.submitted_at')->orderByDesc('a.id')->limit(10)->get()->reverse()->values();
        $total=(int)$summary->total;
        return ['total'=>$total,'average'=>$total?(float)$summary->average:null,
            'best'=>$total?(float)$summary->best:null,'passed'=>(int)$summary->passed,
            'pass_rate'=>$total?100*(int)$summary->passed/$total:null,
            'recent'=>$recent->map(fn($r)=>['id'=>(int)$r->id,'title'=>$r->title,'attempt'=>(int)$r->attempt_number,'submitted'=>$r->submitted_at,'percentage'=>(float)$r->percentage])->all()];
    }
}
