@extends('layouts.dashboard')

@section('title', 'Overview')
@section('page_title', 'Operations Overview')

@section('content')
  <section class="px-kpi-grid">
    <div class="px-card">
      <div class="px-kpi__label">Registered Services</div>
      <div class="px-kpi__val">{{ $totalServices }}</div>
      <div class="px-kpi__sub">{{ $operationalServices }} operational</div>
    </div>
    <div class="px-card">
      <div class="px-kpi__label">Average Uptime</div>
      <div class="px-kpi__val">{{ $avgUptime }}%</div>
      <div class="px-kpi__sub">Across all registered services</div>
    </div>
    <div class="px-card">
      <div class="px-kpi__label">Active Incidents</div>
      <div class="px-kpi__val" style="color:{{ $activeIncidents > 0 ? 'var(--px-warn)' : 'var(--px-primary)' }};">{{ $activeIncidents }}</div>
      <div class="px-kpi__sub">{{ $totalIncidents }} total recorded</div>
    </div>
    <div class="px-card">
      <div class="px-kpi__label">Operational Events</div>
      <div class="px-kpi__val">{{ $eventsCount }}</div>
      <div class="px-kpi__sub">{{ $demoRequestsCount }} landing demo leads</div>
    </div>
  </section>

  <section class="px-grid-2">
    <div class="px-card">
      <div class="px-card-head">
        <h2>Recent Incidents</h2>
        <a class="px-btn px-btn--ghost px-btn--sm" href="{{ route('dashboard.incidents.index') }}">Manage All</a>
      </div>
      <div class="px-table-wrap">
        <table class="px-table">
          <thead>
            <tr>
              <th>Code</th>
              <th>Title</th>
              <th>Severity</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentIncidents as $inc)
              <tr>
                <td><a href="{{ route('dashboard.incidents.show', $inc) }}" style="font-family:var(--px-mono);font-weight:700;color:var(--px-primary);">{{ $inc->incident_code }}</a></td>
                <td>
                  <strong>{{ $inc->title }}</strong>
                  <div style="font-size:12px;color:var(--px-muted);">{{ $inc->service?->name }}</div>
                </td>
                <td><span class="px-badge {{ in_array($inc->severity, ['sev-1','sev-2']) ? 'px-badge--danger' : 'px-badge--warn' }}">{{ $inc->severity }}</span></td>
                <td><span class="px-badge {{ $inc->status === 'resolved' ? 'px-badge--ok' : 'px-badge--info' }}">{{ $inc->status }}</span></td>
              </tr>
            @empty
              <tr><td colspan="4">No incidents recorded yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="px-card">
      <div class="px-card-head">
        <h2>Severity Distribution</h2>
        <a class="px-btn px-btn--ghost px-btn--sm" href="{{ route('dashboard.reports.index') }}">Reports</a>
      </div>
      <div style="display:grid;gap:12px;">
        @foreach($severityBreakdown as $sev => $count)
          @php $pct = $totalIncidents > 0 ? round(($count / $totalIncidents) * 100) : 0; @endphp
          <div>
            <div style="display:flex;justify-content:space-between;font-size:12px;font-weight:700;margin-bottom:4px;">
              <span>{{ strtoupper($sev) }}</span>
              <span>{{ $count }} ({{ $pct }}%)</span>
            </div>
            <div style="height:8px;border-radius:999px;background:var(--px-card-alt);overflow:hidden;">
              <div style="height:100%;width:{{ $pct }}%;background:{{ in_array($sev, ['sev-1','sev-2']) ? 'var(--px-danger)' : 'var(--px-primary)' }};"></div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <section class="px-grid-equal">
    <div class="px-card">
      <div class="px-card-head">
        <h3>Recent Operational Events</h3>
        <a class="px-btn px-btn--ghost px-btn--sm" href="{{ route('dashboard.events.index') }}">View All</a>
      </div>
      <div class="px-table-wrap">
        <table class="px-table">
          <thead><tr><th>Type</th><th>Event</th><th>Ref</th></tr></thead>
          <tbody>
            @forelse($recentEvents as $ev)
              <tr>
                <td><span class="px-badge px-badge--info">{{ $ev->event_type }}</span></td>
                <td>{{ $ev->title }}</td>
                <td style="font-family:var(--px-mono);font-size:12px;">{{ $ev->version_or_ref ?? '—' }}</td>
              </tr>
            @empty
              <tr><td colspan="3">No operational events logged.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="px-card">
      <div class="px-card-head">
        <h3>Recent Audit Activity</h3>
        <a class="px-btn px-btn--ghost px-btn--sm" href="{{ route('dashboard.reports.index') }}">Audit Log</a>
      </div>
      <div class="px-table-wrap">
        <table class="px-table">
          <thead><tr><th>Action</th><th>Actor</th><th>Time</th></tr></thead>
          <tbody>
            @forelse($recentAudits as $log)
              <tr>
                <td><span style="font-family:var(--px-mono);font-size:12px;">{{ $log->action }}</span></td>
                <td>{{ $log->user?->name ?? 'System' }}</td>
                <td style="font-size:12px;color:var(--px-muted);">{{ $log->created_at->diffForHumans() }}</td>
              </tr>
            @empty
              <tr><td colspan="3">No audit entries yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </section>
@endsection
