<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>cPanel Migration Runner — Torvexsa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap">
  <link rel="stylesheet" href="{{ asset('css/pinx-dashboard.css') }}">
</head>
<body style="padding:32px 16px;">
  <div style="max-width:900px;margin:0 auto;display:grid;gap:20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
      <div>
        <h1 style="margin:0;font-size:24px;color:var(--px-heading);">Torvexsa cPanel Migration Runner</h1>
        <p style="margin:4px 0 0;color:var(--px-muted);">Database: <code>{{ config('database.connections.mysql.database') }}</code> ({{ config('database.default') }})</p>
      </div>
      <div style="display:flex;gap:8px;">
        <a class="px-btn px-btn--ghost px-btn--sm" href="{{ route('home') }}">Landing Site</a>
        <a class="px-btn px-btn--ghost px-btn--sm" href="{{ route('login') }}">Dashboard Login</a>
      </div>
    </div>

    @if(!$dbConnected)
      <div class="px-alert px-alert--err">Database connection failed: {{ $dbError }}</div>
    @else
      <div class="px-alert">Database connected. {{ count($ranMigrations) }} migrations ran · {{ count($pendingFiles) }} pending.</div>
    @endif

    @if(session('migration_output'))
      <div class="px-card">
        <div class="px-card-head"><h3>Artisan Output</h3></div>
        <pre style="margin:0;padding:14px;border-radius:10px;background:#0D1117;color:#E2E8F0;font-family:var(--px-mono);font-size:12px;overflow-x:auto;">{{ session('migration_output') }}</pre>
      </div>
    @endif

    @if($errors->any())
      <div class="px-alert px-alert--err">{{ $errors->first() }}</div>
    @endif

    <div class="px-card">
      <div class="px-card-head">
        <h2>Execute Migrations</h2>
        <span class="px-badge {{ count($pendingFiles) > 0 ? 'px-badge--warn' : 'px-badge--ok' }}">
          {{ count($pendingFiles) > 0 ? count($pendingFiles).' Pending' : 'Up to Date' }}
        </span>
      </div>

      <form method="POST" action="{{ route('system.migrations.run') }}" style="display:grid;gap:14px;">
        @csrf
        @if(!auth()->check() || auth()->user()->role !== 'admin')
          <div class="px-field">
            <label for="access_key">Migration Access Key (<code>MIGRATION_KEY</code> in .env)</label>
            <input class="px-input" id="access_key" name="access_key" type="password" placeholder="Enter MIGRATION_KEY" required>
          </div>
        @endif
        <div style="display:flex;flex-wrap:wrap;gap:10px;">
          <button class="px-btn px-btn--primary" type="submit">Run Pending Migrations</button>
          <button class="px-btn px-btn--ghost" type="submit" formaction="{{ route('system.migrations.seed') }}">Seed Initial Demo Data</button>
        </div>
      </form>
    </div>

    <div class="px-card">
      <div class="px-card-head"><h3>Migration Files ({{ count($migrationFiles) }})</h3></div>
      <div class="px-table-wrap">
        <table class="px-table">
          <thead><tr><th>Migration</th><th>Status</th><th>Batch</th></tr></thead>
          <tbody>
            @foreach($migrationFiles as $file)
              @php $ran = array_key_exists($file, $ranMigrations); @endphp
              <tr>
                <td style="font-family:var(--px-mono);font-size:12px;">{{ $file }}</td>
                <td><span class="px-badge {{ $ran ? 'px-badge--ok' : 'px-badge--warn' }}">{{ $ran ? 'Ran' : 'Pending' }}</span></td>
                <td style="font-family:var(--px-mono);">{{ $ran ? $ranMigrations[$file] : '—' }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
