<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function __invoke(): View
    {
        if (!app(\App\Services\Authorization\AccessService::class)->isSuperAdmin(auth()->user())) return view('super-admin.security.staff-home');
        $now = now();
        $stats = [
            'clients' => DB::table('tenants')->count(),
            'active_clients' => DB::table('tenants')->where('status', 'active')->count(),
            'subscriptions' => DB::table('subscriptions')->where('status', 'active')->where('current_period_end', '>', $now)->count(),
            'features' => DB::table('features')->where('is_active', true)->count(),
            'candidates' => DB::table('candidate_profiles')->count(),
            'courses' => DB::table('courses')->count(),
            'exams' => DB::table('examinations')->count(),
            'invoices' => DB::table('invoices')->whereIn('status', ['pending', 'issued', 'overdue'])->count(),
        ];
        $months = collect(range(5, 0))->map(function (int $offset) use ($now) {
            $start = $now->copy()->startOfMonth()->subMonths($offset);
            $end = $start->copy()->addMonth();
            return ['label' => $start->format('M'), 'count' => DB::table('tenants')->where('created_at', '>=', $start)->where('created_at', '<', $end)->count()];
        });
        $recentClients = DB::table('tenants')->select('name', 'slug', 'status', 'created_at')->orderByDesc('id')->limit(6)->get();
        $modules = DB::table('modules')->leftJoin('features', 'features.module_id', '=', 'modules.id')->select('modules.id', 'modules.name', 'modules.is_active')->selectRaw('COUNT(features.id) as feature_count')->groupBy('modules.id', 'modules.name', 'modules.is_active', 'modules.sort_order')->orderBy('modules.sort_order')->orderBy('modules.id')->get();
        $receipts = DB::table('payments')->where('status', 'successful')->where('paid_at', '>=', $now->copy()->startOfMonth())->where('paid_at', '<', $now->copy()->startOfMonth()->addMonth())->select('currency')->selectRaw('SUM(amount_minor) as amount_minor')->groupBy('currency')->get();
        return view('super-admin.home', compact('stats', 'months', 'recentClients', 'modules', 'receipts'));
    }
}
