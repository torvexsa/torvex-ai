@extends('layouts.dashboard')

@section('title', $incident->incident_code)
@section('page_title', 'Incident ' . $incident->incident_code)

@section('content')
  <div style="display:flex;justify-content:space-between;align-items:center;">
    <a class="px-btn px-btn--ghost px-btn--sm" href="{{ route('dashboard.incidents.index') }}">← Back to Incidents</a>
    <span class="px-badge {{ $incident->status === 'resolved' ? 'px-badge--ok' : 'px-badge--warn' }}">{{ strtoupper($incident->status) }}</span>
  </div>

  <section class="px-grid-2">
    <div class="px-card">
      <div class="px-card-head">
        <h2>{{ $incident->title }}</h2>
        <span class="px-badge px-badge--danger">{{ $incident->severity }}</span>
      </div>
      <p>{{ $incident->description ?? 'No description provided.' }}</p>
      <div style="font-size:12px;color:var(--px-muted);margin-bottom:18px;">
        Service: <strong>{{ $incident->service?->name }}</strong> ·
        Environment: <strong>{{ $incident->environment?->name ?? '—' }}</strong> ·
        Alert Ref: <span style="font-family:var(--px-mono);">{{ $incident->alert_reference ?? '—' }}</span>
      </div>

      <form action="{{ route('dashboard.incidents.update', $incident) }}" method="POST" class="px-form-grid">
        @csrf @method('PATCH')
        <div class="px-field">
          <label for="st">Lifecycle Status</label>
          <select class="px-select" id="st" name="status">
            @foreach(['open', 'investigating', 'identified', 'monitoring', 'resolved'] as $st)
              <option value="{{ $st }}" @selected($incident->status === $st)>{{ ucfirst($st) }}</option>
            @endforeach
          </select>
        </div>
        <div class="px-field">
          <label for="resp">Assigned Responder</label>
          <select class="px-select" id="resp" name="assigned_to">
            <option value="">— Unassigned —</option>
            @foreach($users as $u)
              <option value="{{ $u->id }}" @selected($incident->assigned_to === $u->id)>{{ $u->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="px-field px-field--full">
          <label for="rc">Root Cause</label>
          <textarea class="px-textarea" id="rc" name="root_cause" rows="2">{{ $incident->root_cause }}</textarea>
        </div>
        <div class="px-field px-field--full">
          <label for="res">Resolution Summary</label>
          <textarea class="px-textarea" id="res" name="resolution_summary" rows="2">{{ $incident->resolution_summary }}</textarea>
        </div>
        <div class="px-field px-field--full">
          <button class="px-btn px-btn--primary" type="submit">Update Incident Record</button>
        </div>
      </form>
    </div>

    <div class="px-card">
      <div class="px-card-head">
        <h3>Response &amp; Investigation Timeline</h3>
      </div>

      <form action="{{ route('dashboard.incidents.notes.store', $incident) }}" method="POST" style="display:grid;gap:10px;margin-bottom:20px;">
        @csrf
        <select class="px-select" name="note_type">
          <option value="investigation">Investigation Note</option>
          <option value="mitigation">Mitigation Action</option>
          <option value="handoff">Responder Handoff</option>
          <option value="resolution">Resolution Note</option>
        </select>
        <textarea class="px-textarea" name="body" rows="2" required placeholder="Add investigation update or handoff note..."></textarea>
        <button class="px-btn px-btn--primary px-btn--sm" type="submit">Append Note</button>
      </form>

      <div style="display:grid;gap:10px;">
        @forelse($incident->notes as $note)
          <div style="padding:12px;border-radius:10px;background:var(--px-card-alt);border:1px solid var(--px-border);">
            <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--px-muted);margin-bottom:4px;">
              <span class="px-badge px-badge--info">{{ $note->note_type }}</span>
              <span>{{ $note->author?->name ?? 'System' }} · {{ $note->created_at->diffForHumans() }}</span>
            </div>
            <div>{{ $note->body }}</div>
          </div>
        @empty
          <p style="color:var(--px-muted);">No timeline notes added yet.</p>
        @endforelse
      </div>
    </div>
  </section>
@endsection
