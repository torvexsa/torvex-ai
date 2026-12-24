<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard') — Torvexsa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="{{ asset('css/pinx-dashboard.css') }}">
  <script>
    if (localStorage.getItem('torvexsa_theme') === 'dark') {
      document.documentElement.classList.add('dark');
    }
  </script>
</head>
<body>
  <div class="px-shell">
    <!-- Sidebar -->
    <aside class="px-sidebar" id="pxSidebar">
      <a class="px-brand" href="{{ route('dashboard.index') }}">
        <span class="px-brand__logo" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/></svg>
        </span>
        Torvexsa
        <span class="px-brand__badge">OPS</span>
      </a>

      <nav class="px-nav-group" aria-label="Workspace">
        <span class="px-nav-title">Workspace</span>
        <a class="px-nav-item {{ request()->routeIs('dashboard.index') ? 'is-active' : '' }}" href="{{ route('dashboard.index') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
          Overview
        </a>
        <a class="px-nav-item {{ request()->routeIs('dashboard.services.*') ? 'is-active' : '' }}" href="{{ route('dashboard.services.index') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="6" rx="2"/><rect x="2" y="14" width="20" height="6" rx="2"/></svg>
          Service Registry
        </a>
        <a class="px-nav-item {{ request()->routeIs('dashboard.incidents.*') ? 'is-active' : '' }}" href="{{ route('dashboard.incidents.index') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
          Incidents &amp; Alerts
        </a>
        <a class="px-nav-item {{ request()->routeIs('dashboard.events.*') ? 'is-active' : '' }}" href="{{ route('dashboard.events.index') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
          Operational Events
        </a>
      </nav>

      <nav class="px-nav-group" aria-label="Intelligence">
        <span class="px-nav-title">Intelligence &amp; Governance</span>
        <a class="px-nav-item {{ request()->routeIs('dashboard.reports.*') ? 'is-active' : '' }}" href="{{ route('dashboard.reports.index') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
          Reliability Reports
        </a>
        <a class="px-nav-item" href="{{ route('home') }}" target="_blank">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
          Public Landing Site
        </a>
      </nav>

      <div class="px-sidebar__foot">
        <strong>{{ auth()->user()->name }}</strong>
        <div style="color:var(--px-muted);margin-top:2px;">{{ ucfirst(auth()->user()->role) }} · {{ auth()->user()->job_title ?? 'Operations' }}</div>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="px-main">
      <header class="px-topbar">
        <div class="px-topbar__left">
          <button class="px-icon-btn" type="button" id="pxMenuToggle" aria-label="Toggle sidebar">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
          </button>
          <h1 class="px-topbar__title">@yield('page_title', 'Overview')</h1>
        </div>

        <div class="px-topbar__right">
          <button class="px-icon-btn" type="button" id="pxThemeToggle" title="Toggle Light/Dark theme" aria-label="Toggle theme">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2"/></svg>
          </button>

          <span class="px-user-pill">
            <span class="px-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
            {{ auth()->user()->name }}
          </span>

          <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button class="px-btn px-btn--ghost px-btn--sm" type="submit">Sign Out</button>
          </form>
        </div>
      </header>

      <main class="px-content">
        @if(session('success'))
          <div class="px-alert">{{ session('success') }}</div>
        @endif
        @if($errors->any())
          <div class="px-alert px-alert--err">
            {{ $errors->first() }}
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>

  <script>
    document.getElementById('pxThemeToggle')?.addEventListener('click', () => {
      const isDark = document.documentElement.classList.toggle('dark');
      localStorage.setItem('torvexsa_theme', isDark ? 'dark' : 'light');
    });
    document.getElementById('pxMenuToggle')?.addEventListener('click', () => {
      document.getElementById('pxSidebar')?.classList.toggle('is-open');
    });
  </script>
</body>
</html>
