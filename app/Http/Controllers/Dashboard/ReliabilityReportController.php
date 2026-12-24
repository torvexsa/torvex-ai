<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DemoRequest;
use App\Models\Incident;
use App\Models\OperationalEvent;
use App\Models\ReliabilityReport;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReliabilityReportController extends Controller
{
    public function index(): View
    {
        $services = Service::withCount('incidents')->get();
        $incidentsBySeverity = [
            'sev-1' => Incident::where('severity', 'sev-1')->count(),
            'sev-2' => Incident::where('severity', 'sev-2')->count(),
            'sev-3' => Incident::where('severity', 'sev-3')->count(),
            'sev-4' => Incident::where('severity', 'sev-4')->count(),
        ];
        $incidentsByStatus = [
            'open' => Incident::where('status', 'open')->count(),
            'investigating' => Incident::where('status', 'investigating')->count(),
            'identified' => Incident::where('status', 'identified')->count(),
            'monitoring' => Incident::where('status', 'monitoring')->count(),
            'resolved' => Incident::where('status', 'resolved')->count(),
        ];

        $reports = ReliabilityReport::with('generator')->latest()->get();
        $auditLogs = AuditLog::with('user')->latest()->take(25)->get();
        $demoRequests = DemoRequest::latest()->take(15)->get();

        return view('dashboard.reports.index', compact(
            'services',
            'incidentsBySeverity',
            'incidentsByStatus',
            'reports',
            'auditLogs',
            'demoRequests'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'report_period' => ['required', 'string', 'max:60'],
        ]);

        $snapshot = [
            'total_services' => Service::count(),
            'avg_uptime_pct' => round((float) Service::avg('uptime_pct'), 2),
            'total_incidents' => Incident::count(),
            'resolved_incidents' => Incident::where('status', 'resolved')->count(),
            'operational_events' => OperationalEvent::count(),
        ];

        $report = ReliabilityReport::create([
            'title' => $validated['title'],
            'report_period' => $validated['report_period'],
            'generated_by' => Auth::id(),
            'metrics_snapshot' => $snapshot,
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'report.generated',
            'entity_type' => 'ReliabilityReport',
            'entity_id' => $report->id,
            'changes' => ['title' => $report->title],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Reliability report snapshot generated.');
    }

    public function downloadCsv(): StreamedResponse
    {
        $incidents = Incident::with(['service', 'environment', 'assignee'])->orderByDesc('detected_at')->get();

        return response()->streamDownload(function () use ($incidents) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Code', 'Title', 'Service', 'Environment', 'Severity', 'Priority', 'Status', 'Responder', 'Detected At', 'Resolved At']);
            foreach ($incidents as $inc) {
                fputcsv($out, [
                    $inc->incident_code,
                    $inc->title,
                    $inc->service?->name,
                    $inc->environment?->name,
                    strtoupper($inc->severity),
                    strtoupper($inc->priority),
                    ucfirst($inc->status),
                    $inc->assignee?->name ?? 'Unassigned',
                    optional($inc->detected_at)->toDateTimeString(),
                    optional($inc->resolved_at)->toDateTimeString(),
                ]);
            }
            fclose($out);
        }, 'torvexsa-reliability-incidents-'.date('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
