@extends('layouts.dashboard')

@section('title', 'Operational Events')
@section('page_title', 'Operational Event Management')

@section('content')
  <section class="px-card">
    <div class="px-card-head">
      <h2>Log Operational Event</h2>
      <span class="px-badge px-badge--info">BA 3.3 Records</span>
    </div>
    <form action="{{ route('dashboard.events.store') }}" method="POST" class="px-form-grid">
      @csrf
      <div class="px-field">
        <label for="evType">Event Type *</label>
        <select class="px-select" id="evType" name="event_type">
          <option value="deployment">Deployment</option>
          <option value="maintenance">Maintenance Activity</option>
          <option value="config_change">Configuration Change</option>
          <option value="observation">Operational Observation</option>
        </select>
      </div>
      <div class="px-field">
        <label for="evRef">Version / Change Ref</label>
        <input class="px-input" id="evRef" name="version_or_ref" placeholder="v4.19.0 / CFG-901">
      </div>
      <div class="px-field px-field--full">
        <label for="evTitle">Event Title *</label>
        <input class="px-input" id="evTitle" name="title" required placeholder="Canary rollout for Edge API Gateway">
      </div>
      <div class="px-field">
        <label for="evSvc">Related Service</label>
        <select class="px-select" id="evSvc" name="service_id">
          <option value="">— None —</option>
          @foreach($services as $svc)
            <option value="{{ $svc->id }}">{{ $svc->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="px-field">
        <label for="evInc">Related Incident</label>
        <select class="px-select" id="evInc" name="incident_id">
          <option value="">— None —</option>
          @foreach($incidents as $inc)
            <option value="{{ $inc->id }}">{{ $inc->incident_code }} — {{ $inc->title }}</option>
          @endforeach
        </select>
      </div>
      <div class="px-field px-field--full">
        <label for="evDesc">Details</label>
        <textarea class="px-textarea" id="evDesc" name="description" rows="2"></textarea>
      </div>
      <div class="px-field px-field--full">
        <button class="px-btn px-btn--primary" type="submit">Log Event</button>
      </div>
    </form>
  </section>

  <section class="px-card">
    <div class="px-card-head">
      <h2>Operational Event History ({{ $events->count() }})</h2>
    </div>
    <div class="px-table-wrap">
      <table class="px-table">
        <thead>
          <tr><th>Type</th><th>Title</th><th>Service</th><th>Ref</th><th>Performed By</th><th>Time</th></tr>
        </thead>
        <tbody>
          @foreach($events as $ev)
            <tr>
              <td><span class="px-badge px-badge--info">{{ $ev->event_type }}</span></td>
              <td><strong>{{ $ev->title }}</strong><div style="font-size:12px;color:var(--px-muted);">{{ $ev->description }}</div></td>
              <td>{{ $ev->service?->name ?? '—' }}</td>
              <td style="font-family:var(--px-mono);">{{ $ev->version_or_ref ?? '—' }}</td>
              <td>{{ $ev->performer?->name ?? 'System' }}</td>
              <td style="font-size:12px;color:var(--px-muted);">{{ optional($ev->occurred_at)->diffForHumans() }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
@endsection
