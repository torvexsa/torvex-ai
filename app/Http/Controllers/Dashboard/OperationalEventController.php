<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Environment;
use App\Models\Incident;
use App\Models\OperationalEvent;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OperationalEventController extends Controller
{
    public function index(Request $request): View
    {
        $query = OperationalEvent::with(['service', 'environment', 'incident', 'performer'])
            ->orderByDesc('occurred_at');

        if ($request->filled('event_type')) {
            $query->where('event_type', $request->string('event_type'));
        }

        $events = $query->get();
        $services = Service::orderBy('name')->get();
        $environments = Environment::orderBy('name')->get();
        $incidents = Incident::orderByDesc('detected_at')->take(15)->get();

        return view('dashboard.events.index', compact('events', 'services', 'environments', 'incidents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'event_type' => ['required', 'in:deployment,maintenance,config_change,observation'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'service_id' => ['nullable', 'exists:services,id'],
            'environment_id' => ['nullable', 'exists:environments,id'],
            'incident_id' => ['nullable', 'exists:incidents,id'],
            'version_or_ref' => ['nullable', 'string', 'max:80'],
        ]);

        $event = OperationalEvent::create(array_merge($validated, [
            'performed_by' => Auth::id(),
            'occurred_at' => now(),
        ]));

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'event.logged',
            'entity_type' => 'OperationalEvent',
            'entity_id' => $event->id,
            'changes' => ['type' => $event->event_type, 'title' => $event->title],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Operational event recorded.');
    }
}
