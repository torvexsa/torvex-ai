<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Environment;
use App\Models\Service;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceRegistryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Service::with(['team', 'environment'])->orderBy('name');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('environment_id')) {
            $query->where('environment_id', $request->integer('environment_id'));
        }

        $services = $query->get();
        $teams = Team::orderBy('name')->get();
        $environments = Environment::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('dashboard.services.index', compact('services', 'teams', 'environments', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:80'],
            'criticality' => ['required', 'in:tier-1,tier-2,tier-3'],
            'status' => ['required', 'in:operational,degraded,outage,maintenance'],
            'uptime_pct' => ['required', 'numeric', 'min:0', 'max:100'],
            'team_id' => ['nullable', 'exists:teams,id'],
            'environment_id' => ['nullable', 'exists:environments,id'],
            'owner_user_id' => ['nullable', 'exists:users,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'dependency_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $slug = Str::slug($validated['name']);
        if (Service::where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $service = Service::create(array_merge($validated, ['slug' => $slug]));

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'service.created',
            'entity_type' => 'Service',
            'entity_id' => $service->id,
            'changes' => ['name' => $service->name, 'status' => $service->status],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Service '{$service->name}' registered successfully.");
    }

    public function updateStatus(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:operational,degraded,outage,maintenance'],
            'uptime_pct' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $oldStatus = $service->status;
        $service->update($validated);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'service.updated',
            'entity_type' => 'Service',
            'entity_id' => $service->id,
            'changes' => ['from' => $oldStatus, 'to' => $service->status],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Updated status for '{$service->name}'.");
    }

    public function destroy(Request $request, Service $service): RedirectResponse
    {
        $name = $service->name;
        $id = $service->id;
        $service->delete();

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'service.deleted',
            'entity_type' => 'Service',
            'entity_id' => $id,
            'changes' => ['name' => $name],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Service '{$name}' removed from registry.");
    }
}
