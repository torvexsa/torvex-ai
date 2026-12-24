@extends('layouts.dashboard')

@section('title', 'Service Registry')
@section('page_title', 'Service & Infrastructure Registry')

@section('content')
  <section class="px-card">
    <div class="px-card-head">
      <h2>Register New Service</h2>
      <span class="px-badge px-badge--info">BA 3.1 Inventory</span>
    </div>
    <form action="{{ route('dashboard.services.store') }}" method="POST" class="px-form-grid">
      @csrf
      <div class="px-field">
        <label for="svcName">Service Name *</label>
        <input class="px-input" id="svcName" name="name" required placeholder="Auth Token Service">
      </div>
      <div class="px-field">
        <label for="svcCat">Category *</label>
        <input class="px-input" id="svcCat" name="category" required value="Core API">
      </div>
      <div class="px-field">
        <label for="svcCrit">Criticality *</label>
        <select class="px-select" id="svcCrit" name="criticality">
          <option value="tier-1">Tier-1 (Mission Critical)</option>
          <option value="tier-2">Tier-2 (Important)</option>
          <option value="tier-3">Tier-3 (Standard)</option>
        </select>
      </div>
      <div class="px-field">
        <label for="svcStatus">Initial Status *</label>
        <select class="px-select" id="svcStatus" name="status">
          <option value="operational">Operational</option>
          <option value="degraded">Degraded</option>
          <option value="maintenance">Maintenance</option>
          <option value="outage">Outage</option>
        </select>
      </div>
      <div class="px-field">
        <label for="svcTeam">Responsible Team</label>
        <select class="px-select" id="svcTeam" name="team_id">
          <option value="">— Select Team —</option>
          @foreach($teams as $team)
            <option value="{{ $team->id }}">{{ $team->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="px-field">
        <label for="svcEnv">Environment</label>
        <select class="px-select" id="svcEnv" name="environment_id">
          <option value="">— Select Environment —</option>
          @foreach($environments as $env)
            <option value="{{ $env->id }}">{{ $env->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="px-field">
        <label for="svcUptime">Uptime % *</label>
        <input class="px-input" id="svcUptime" name="uptime_pct" type="number" step="0.01" min="0" max="100" value="99.99" required>
      </div>
      <div class="px-field">
        <label for="svcDeps">Dependency Notes</label>
        <input class="px-input" id="svcDeps" name="dependency_notes" placeholder="Depends on Primary Ledger DB">
      </div>
      <div class="px-field px-field--full">
        <button class="px-btn px-btn--primary" type="submit">Register Service</button>
      </div>
    </form>
  </section>

  <section class="px-card">
    <div class="px-card-head">
      <h2>Registered Services ({{ $services->count() }})</h2>
      <form method="GET" style="display:flex;gap:8px;">
        <select class="px-select" name="status" onchange="this.form.submit()" style="width:auto;">
          <option value="">All Statuses</option>
          <option value="operational" @selected(request('status') === 'operational')>Operational</option>
          <option value="degraded" @selected(request('status') === 'degraded')>Degraded</option>
          <option value="maintenance" @selected(request('status') === 'maintenance')>Maintenance</option>
          <option value="outage" @selected(request('status') === 'outage')>Outage</option>
        </select>
      </form>
    </div>

    <div class="px-table-wrap">
      <table class="px-table">
        <thead>
          <tr>
            <th>Service</th>
            <th>Environment / Team</th>
            <th>Criticality</th>
            <th>Uptime</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($services as $svc)
            <tr>
              <td>
                <strong>{{ $svc->name }}</strong>
                <div style="font-size:12px;color:var(--px-muted);">{{ $svc->category }}</div>
              </td>
              <td>
                {{ $svc->environment?->name ?? '—' }}
                <div style="font-size:12px;color:var(--px-muted);">{{ $svc->team?->name ?? 'Unassigned' }}</div>
              </td>
              <td><span class="px-badge px-badge--info">{{ $svc->criticality }}</span></td>
              <td style="font-family:var(--px-mono);font-weight:700;">{{ $svc->uptime_pct }}%</td>
              <td>
                <form action="{{ route('dashboard.services.status', $svc) }}" method="POST" style="display:flex;gap:6px;align-items:center;">
                  @csrf @method('PATCH')
                  <select class="px-select" name="status" onchange="this.form.submit()" style="padding:5px 8px;width:auto;">
                    @foreach(['operational', 'degraded', 'maintenance', 'outage'] as $st)
                      <option value="{{ $st }}" @selected($svc->status === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                  </select>
                </form>
              </td>
              <td>
                <form action="{{ route('dashboard.services.destroy', $svc) }}" method="POST" onsubmit="return confirm('Remove this service?');">
                  @csrf @method('DELETE')
                  <button class="px-btn px-btn--danger px-btn--sm" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
@endsection
