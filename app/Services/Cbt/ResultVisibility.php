<?php
namespace App\Services\Cbt;

/** Shared policy for both delivery engines. A release timestamp, not a browser flag, authorizes display. */
final class ResultVisibility
{
    public static function policy(mixed $settings): array
    {
        $s=AttemptFinalizer::json($settings);
        return ['immediate'=>($s['result_visibility']['immediate']??false)===true,
                'breakdown'=>($s['result_visibility']['breakdown']??true)===true,
                'review'=>($s['result_visibility']['review']??false)===true,
                'responses'=>($s['result_visibility']['responses']??false)===true];
    }
    public static function visible(?object $r): bool
    {
        return $r!==null && in_array($r->status,['graded','published'],true) && $r->published_at!==null;
    }
    public static function final(?object $r): bool
    {
        return $r!==null && in_array($r->status,['graded','published'],true);
    }
    public static function classify(object $q): string
    {
        $v=AttemptFinalizer::json($q->response??null)['value']??null;
        if($v===null||$v===[]||(is_string($v)&&trim($v)===''))return 'unanswered';
        if($q->score===null)return 'pending';
        $score=AttemptFinalizer::units($q->score);$marks=AttemptFinalizer::units($q->marks);
        return $score>=$marks?'correct':($score>0?'partial':'incorrect');
    }
    public static function breakdown(iterable $questions): array
    {
        $out=['total'=>0,'correct'=>0,'incorrect'=>0,'unanswered'=>0,'partial'=>0,'pending'=>0];
        foreach($questions as $q){$out['total']++;$out[self::classify($q)]++;}return $out;
    }
    public static function label($n): string {return rtrim(rtrim(number_format((float)$n,4,'.',''),'0'),'.');}
    public static function studentMessage(?object $r,string $attemptStatus): string
    {
        if($attemptStatus==='in_progress')return 'This attempt is still in progress. Submit it or wait for finalisation before checking results.';
        if(!$r||!self::final($r))return 'Grading is not yet complete. Check your attempt history again later.';
        return 'Your assessment was submitted successfully. Your institution has not made the results available. Check My results again later.';
    }
}
