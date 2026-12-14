<?php
namespace App\Services\Cbt;

/** Read-only operational indicators. Never substitutes for the exam engine's access checks. */
final class CentreReadiness
{
    public static function phase(object $schedule, string $now): string
    {
        if ($schedule->status !== 'scheduled') return 'Unavailable';
        if ($schedule->closes_at <= $now) return 'Closed';
        if ($schedule->exam_status !== 'published') return 'Not available';
        return $schedule->opens_at > $now ? 'Upcoming' : 'Open';
    }

    public static function checks(object $s, string $now, array $m): array
    {
        $checks = [];
        $add = function (string $level, string $message, string $tab) use (&$checks) {
            $checks[] = compact('level', 'message', 'tab');
        };
        if ($s->status !== 'scheduled') $add('Unavailable', 'This schedule is not scheduled for delivery.', 'planning');
        if ($s->opens_at >= $s->closes_at) $add('Attention', 'Opening must precede closing.', 'planning');
        if ($s->closes_at > $now && $s->exam_status !== 'published') $add('Attention', 'The examination is not published; new attempts may be unavailable.', 'exam');
        if (isset($m['sections']) && !$m['sections'] && $s->closes_at > $now) $add('Attention', 'No examination sections are configured.', 'exam');
        if (!empty($m['empty_sections']) && $s->closes_at > $now) $add('Attention', 'One or more examination sections have no configured questions or pools.', 'exam');
        if (!empty($m['conflicts']) && $s->closes_at > $now) $add('Attention', 'One or more reserved halls overlap another stored hall reservation.', 'planning');
        if (!$m['assigned']) $add('Attention', 'No individual candidates are assigned to this schedule.', 'exam');
        if (!$m['halls']) $add('Advisory', 'No physical hall reservations. This is valid for standard CBT without venue planning.', 'planning');
        if ($m['halls'] && $m['unallocated']) $add('Advisory', 'Some candidates have no logistical hall allocation. Verify whether they need physical seating.', 'allocations');
        if ($m['over_capacity']) $add('Attention', 'One or more reservations exceed current hall or reserved capacity. Review the physical plan.', 'planning');
        if ($m['inactive_centres']) $add('Attention', 'One or more reserved halls are in inactive centres.', 'centres');
        if ($m['uncovered']) $add('Advisory', 'Some reserved halls have no active, duty-authorised invigilator coverage.', 'duties');
        if ($m['invalid_duties']) $add('Advisory', 'Some assigned duties belong to inactive or unauthorised staff.', 'duties');
        return $checks;
    }

    public static function attemptCounts(iterable $rows): array
    {
        $counts = ['Not started'=>0,'In progress'=>0,'Submitted'=>0,'Other'=>0];
        foreach ($rows as $row) {
            $label = match ($row->latest_status) { null=>'Not started', 'in_progress'=>'In progress', 'submitted'=>'Submitted', default=>'Other' };
            $counts[$label] += (int)$row->aggregate;
        }
        return $counts;
    }
}
