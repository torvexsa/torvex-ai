@extends('layouts.dashboard')

@section('title', 'Incidents & Alerts')
@section('page_title', 'Incident & Alert Management')

@section('content')
  <section class="px-card">
    <div class="px-card-head">
      <h2>Register New Incident</h2>
      <span class="px-badge px-badge--danger">BA 3.2 Tracking</span>
    </div>
    <form action="{{ route('dashboard.incidents.store') }}" method="POST" class="px-form-grid">
      @csrf
      <div class="px-field px-field--full">
        <label for="incTitle">Incident Title *</label>
        <input class="px-input" id="incTitle" name="title" required placeholder="e.g., Elevated 502 errors on Edge API Gateway">
      </div>
      <div class="px-field">
        <label for="incService">Affected Service *</label>
        <select class="px-select" id="incService" name="service_id" required>
          @foreach($services as $svc)
            <option value="{{ $svc->id }}">{{ $svc->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="px-field">
        <label for="incEnv">Environment</label>
        <select class="px-select" id="incEnv" name="environment_id">
          @foreach($environments as $env)
            <option value="{{ $env->id }}">{{ $env->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="px-field">
        <label for="incSev">Severity *</label>
        <select class="px-select" id="incSev" name="severity">
          <option value="sev-1">SEV-1 (Critical)</option>
          <option value="sev-2" selected>SEV-2 (High)</option>
          <option value="sev-3">SEV-3 (Medium)</option>
          <option value="sev-4">SEV-4 (Low)</option>
        </select>
      </div>
      <div class="px-field">
        <label for="incPri">Priority *</label>
        <select class="px-select" id="incPri" name="priority">
          <option value="p1">P1</option>
          <option value="p2" selected>P2</option>
          <option value="p3">P3</option>
          <option value="p4">P4</option>
        </select>
      </div>
      <div class="px-field">
        <label for="incAlert">Alert Reference</label>
        <input class="px-input" id="incAlert" name="alert_reference" placeholder="ALT-GW-1042">
      </div>
      <div class="px-field">
        <label for="incAssignee">Assign Responder</label>
        <select class="px-select" id="incAssignee" name="assigned_to">
          <option value="">— Unassigned —</option>
          @foreach($users as $u)
            <option value="{{ $u->id }}">{{ $u->name }} ({{ ucfirst($u->role) }})</option>
          @endforeach
        </select>
      </div>
      <div class="px-field px-field--full">
        <label for="incDesc">Description</label>
        <textarea class="px-textarea" id="incDesc" name="description" rows="2" placeholder="Impact summary and initial observations..."></textarea>
      </div>
      <div class="px-field px-field--full">
        <button class="px-btn px-btn--primary" type="submit">Create Incident Record</button>
      </div>
    </form>
  </section>

  <section class="px-card">
    <div class="px-card-head">
      <h2>Incident Records ({{ $incidents->count() }})</h2>
      <form method="GET" style="display:flex;gap:8px;">
        <select class="px-select" name="status" onchange="this.form.submit()" style="width:auto;">
          <option value="">All Statuses</option>
          @foreach(['open', 'investigating', 'identified', 'monitoring', 'resolved'] as $st)
            <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
          @endforeach
        </select>
      </form>
    </div>

    <div class="px-table-wrap">
      <table class="px-table">
        <thead>
          <tr>
            <th>Code</th>
            <th>Title &amp; Service</th>
            <th>Severity</th>
            <th>Responder</th>
            <th>Status</th>
            <th>Detected</th>
          </tr>
        </thead>
        <tbody>
          @foreach($incidents as $inc)
            <tr>
              <td><a href="{{ route('dashboard.incidents.show', $inc) }}" style="font-family:var(--px-mono);font-weight:700;color:var(--px-primary);">{{ $inc->incident_code }}</a></td>
              <td>
                <a href="{{ route('dashboard.incidents.show', $inc) }}"><strong>{{ $inc->title }}</strong></a>
                <div style="font-size:12px;color:var(--px-muted);">{{ $inc->service?->name }} · {{ $inc->alert_reference ?? 'No alert ref' }}</div>
              </td>
              <td><span class="px-badge {{ in_array($inc->severity, ['sev-1','sev-2']) ? 'px-badge--danger' : 'px-badge--warn' }}">{{ $inc->severity }}</span></td>
              <td>{{ $inc->assignee?->name ?? 'Unassigned' }}</td>
              <td><span class="px-badge {{ $inc->status === 'resolved' ? 'px-badge--ok' : 'px-badge--info' }}">{{ $inc->status }}</span></td>
              <td style="font-size:12px;color:var(--px-muted);">{{ optional($inc->detected_at)->diffForHumans() }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
@endsection
