<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In — Torvexsa Reliability Workspace</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="{{ asset('css/pinx-dashboard.css') }}">
</head>
<body>
  <div class="px-login-wrap">
    <div class="px-login-hero">
      <div>
        <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;gap:10px;font-weight:800;font-size:20px;">
          <span class="px-brand__logo" style="background:rgba(255,255,255,0.14);color:#C9B5FF;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/></svg>
          </span>
          Torvexsa
        </a>
        <h1>Cloud Reliability &amp; Incident Intelligence Workspace</h1>
        <p style="color:rgba(255,255,255,0.78);max-width:44ch;">
          Manage service inventories, track incident lifecycles, log operational events, and export reliability reports from one governed console.
        </p>
      </div>
      <div style="font-size:13px;color:rgba(255,255,255,0.65);">
        Torvexsa Digital Solutions · Founded 07 Nov 2023 · SL &amp; USA
        @include('components.social-links')
      </div>
    </div>

    <div class="px-login-card-wrap">
      <div class="px-login-card">
        <h2 style="margin:0 0 6px;font-size:22px;color:var(--px-heading);">Sign in to Torvexsa</h2>
        <p style="margin:0 0 22px;color:var(--px-muted);">Enter your operations credentials to access the dashboard.</p>

        @if($errors->any())
          <div class="px-alert px-alert--err" style="margin-bottom:16px;">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST" style="display:grid;gap:14px;">
          @csrf
          <div class="px-field">
            <label for="email">Work Email</label>
            <input class="px-input" id="email" type="email" name="email" value="{{ old('email', 'tharunika@torvexsa.net') }}" required autofocus>
          </div>
          <div class="px-field">
            <label for="password">Password</label>
            <input class="px-input" id="password" type="password" name="password" value="Torvexsa@2026" required>
          </div>
          <label style="display:flex;align-items:center;gap:8px;font-size:13px;">
            <input type="checkbox" name="remember"> Keep me signed in
          </label>
          @if(config('services.turnstile.site_key'))
            <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
          @endif
          <button class="px-btn px-btn--primary" type="submit" style="width:100%;padding:11px;">
            Sign In to Workspace
          </button>
        </form>

        <div class="px-demo-box">
          <strong>Seeded Demo Accounts</strong><br>
          Admin: <code>tharunika@torvexsa.net</code> / <code>Torvexsa@2026</code><br>
          Responder: <code>sre.oncall@torvexsa.net</code> / <code>Torvexsa@2026</code>
        </div>
      </div>
    </div>
  </div>
  @if(config('services.turnstile.site_key'))
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
  @endif
</body>
</html>
