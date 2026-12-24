<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DemoRequest;
use App\Models\Incident;
use App\Models\OperationalEvent;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalServices = Service::count();
        $operationalServices = Service::where('status', 'operational')->count();
        $avgUptime = round((float) Service::avg('uptime_pct'), 2);
        $activeIncidents = Incident::where('status', '!=', 'resolved')->count();
        $totalIncidents = Incident::count();
        $eventsCount = OperationalEvent::count();

        $recentIncidents = Incident::with(['service', 'environment', 'assignee'])
            ->orderByDesc('detected_at')
            ->take(5)
            ->get();

        $recentEvents = OperationalEvent::with(['service', 'environment', 'performer'])
            ->orderByDesc('occurred_at')
            ->take(5)
            ->get();

        $severityBreakdown = [
            'sev-1' => Incident::where('severity', 'sev-1')->count(),
            'sev-2' => Incident::where('severity', 'sev-2')->count(),
            'sev-3' => Incident::where('severity', 'sev-3')->count(),
            'sev-4' => Incident::where('severity', 'sev-4')->count(),
        ];

        $demoRequestsCount = DemoRequest::count();
        $recentAudits = AuditLog::with('user')->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalServices',
            'operationalServices',
            'avgUptime',
            'activeIncidents',
            'totalIncidents',
            'eventsCount',
            'recentIncidents',
            'recentEvents',
            'severityBreakdown',
            'demoRequestsCount',
            'recentAudits'
        ));
    }
}
