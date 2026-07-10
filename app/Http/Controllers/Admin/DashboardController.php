<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\SiteVisit;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $today = now()->startOfDay();

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'totalVisits' => SiteVisit::query()->count(),
                'uniqueVisitors' => SiteVisit::query()->distinct('visitor_hash')->count('visitor_hash'),
                'todayVisits' => SiteVisit::query()->where('visited_at', '>=', $today)->count(),
                'todayUniqueVisitors' => SiteVisit::query()
                    ->where('visited_at', '>=', $today)
                    ->distinct('visitor_hash')
                    ->count('visitor_hash'),
                'totalMessages' => ContactMessage::query()->count(),
                'unreadMessages' => ContactMessage::query()->whereNull('read_at')->count(),
            ],
            'topPages' => SiteVisit::query()
                ->select('path', DB::raw('count(*) as visits'))
                ->groupBy('path')
                ->orderByDesc('visits')
                ->limit(6)
                ->get(),
            'recentMessages' => ContactMessage::query()
                ->latest()
                ->limit(5)
                ->get(['id', 'full_name', 'email', 'section', 'pack', 'message', 'read_at', 'created_at']),
        ]);
    }
}
