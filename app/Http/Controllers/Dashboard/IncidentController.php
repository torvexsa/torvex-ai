<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Environment;
use App\Models\Incident;
use App\Models\IncidentNote;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class IncidentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Incident::with(['service', 'environment', 'assignee'])->orderByDesc('detected_at');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('severity')) {
            $query->where('severity', $request->string('severity'));
        }

        $incidents = $query->get();
        $services = Service::orderBy('name')->get();
        $environments = Environment::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('dashboard.incidents.index', compact('incidents', 'services', 'environments', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'service_id' => ['required', 'exists:services,id'],
            'environment_id' => ['nullable', 'exists:environments,id'],
            'severity' => ['required', 'in:sev-1,sev-2,sev-3,sev-4'],
            'priority' => ['required', 'in:p1,p2,p3,p4'],
            'alert_reference' => ['nullable', 'string', 'max:120'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        $nextNumber = (Incident::max('id') ?? 0) + 4095;
        $code = 'INC-'.$nextNumber;

        $incident = Incident::create(array_merge($validated, [
            'incident_code' => $code,
            'status' => 'open',
            'reported_by' => Auth::id(),
            'detected_at' => now(),
        ]));

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'incident.created',
            'entity_type' => 'Incident',
            'entity_id' => $incident->id,
            'changes' => ['code' => $code, 'severity' => $incident->severity],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Incident {$code} registered.");
    }

    public function show(Incident $incident): View
    {
        $incident->load(['service', 'environment', 'assignee', 'notes.author']);
        $users = User::orderBy('name')->get();

        return view('dashboard.incidents.show', compact('incident', 'users'));
    }

    public function update(Request $request, Incident $incident): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,investigating,identified,monitoring,resolved'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'root_cause' => ['nullable', 'string', 'max:2000'],
            'resolution_summary' => ['nullable', 'string', 'max:2000'],
        ]);

        $oldStatus = $incident->status;
        if ($validated['status'] === 'investigating' && ! $incident->acknowledged_at) {
            $validated['acknowledged_at'] = now();
        }
        if ($validated['status'] === 'resolved' && ! $incident->resolved_at) {
            $validated['resolved_at'] = now();
        }

        $incident->update($validated);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'incident.updated',
            'entity_type' => 'Incident',
            'entity_id' => $incident->id,
            'changes' => ['code' => $incident->incident_code, 'from' => $oldStatus, 'to' => $incident->status],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Incident {$incident->incident_code} updated.");
    }

    public function addNote(Request $request, Incident $incident): RedirectResponse
    {
        $validated = $request->validate([
            'note_type' => ['required', 'in:investigation,handoff,mitigation,resolution'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        IncidentNote::create([
            'incident_id' => $incident->id,
            'user_id' => Auth::id(),
            'note_type' => $validated['note_type'],
            'body' => $validated['body'],
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'incident.note_added',
            'entity_type' => 'Incident',
            'entity_id' => $incident->id,
            'changes' => ['code' => $incident->incident_code, 'note_type' => $validated['note_type']],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Response note added to timeline.');
    }
}
