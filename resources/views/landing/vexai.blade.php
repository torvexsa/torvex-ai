<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="VexAI v1 Chat — Torvexsa's interactive AI Incident & Cloud Reliability Assistant showcase powered by Rive state animations and NVIDIA NeMo + NIM.">
  <title>VexAI v1 Chat — Torvexsa AI Demo Showcase</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Caveat:wght@600&family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="{{ asset('css/torvexsa.css') }}">
  <style>
    .vex-orb-wrap {
      position: relative;
      display: grid;
      place-items: center;
      padding: 28px;
      border-radius: 22px;
      background: #140A28;
      color: #fff;
      overflow: hidden;
    }
    .vex-orb {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      background: radial-gradient(circle at 35% 35%, #C9B5FF, #7B57E0 55%, #2A1650);
      box-shadow: 0 0 48px rgba(201, 181, 255, 0.45);
      transition: transform 0.4s ease, box-shadow 0.4s ease;
      animation: orbFloat 4s ease-in-out infinite;
    }
    .vex-orb.is-thinking {
      transform: scale(1.12);
      box-shadow: 0 0 64px rgba(0, 178, 123, 0.65);
    }
    @keyframes orbFloat {
      0%, 100% { transform: translateY(0) scale(1); }
      50% { transform: translateY(-6px) scale(1.03); }
    }
    .vex-chat-box {
      background: var(--card);
      border: 1px solid var(--line);
      border-radius: 20px;
      padding: 22px;
      display: grid;
      gap: 14px;
      box-shadow: var(--shadow);
    }
    .vex-messages {
      display: grid;
      gap: 10px;
      max-height: 280px;
      overflow-y: auto;
      padding-right: 4px;
    }
    .vex-msg {
      padding: 12px 14px;
      border-radius: 12px;
      font-size: 14px;
      line-height: 1.5;
    }
    .vex-msg--user {
      background: var(--surface);
      border: 1px solid var(--line);
      justify-self: end;
      max-width: 85%;
    }
    .vex-msg--bot {
      background: var(--card-2);
      color: var(--heading);
      justify-self: start;
      max-width: 92%;
    }
    .vex-prompts {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }
    .vex-prompt-btn {
      border: 1px solid var(--line-strong);
      background: var(--surface);
      color: var(--heading);
      padding: 6px 12px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
    }
    .vex-prompt-btn:hover {
      border-color: var(--primary);
      background: var(--card-2);
    }
  </style>
</head>
<body>
  <header class="site-header">
    <div class="site-header__inner">
      <a class="brand" href="{{ route('home') }}">
        <span class="brand__mark" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/></svg>
        </span>
        Torvexsa
      </a>
      <nav class="menu" aria-label="VexAI navigation">
        <ul class="menu__list">
          <li><a class="menu__link" href="{{ route('home') }}">Main Landing</a></li>
          <li><a class="menu__link is-active" href="{{ route('vexai.show') }}">VexAI v1 Chat</a></li>
          <li><a class="menu__link" href="#sdk-stack">NVIDIA + Rive Stack</a></li>
          <li><a class="menu__link" href="{{ route('login') }}">Dashboard</a></li>
        </ul>
      </nav>
      <div class="site-header__actions">
        <a class="btn-x btn-x--accent" href="{{ route('home') }}#contact">Request Full Demo</a>
      </div>
    </div>
  </header>

  <main>
    <section class="hero-s">
      <div class="hero-s__frame">
        <span class="hero-s__giant" aria-hidden="true">VEXAI</span>

        <div class="hero-s__left">
          <div class="hero-s__meta">
            <span>Demo Solution Showcase</span>
            <span>Rive + NVIDIA NeMo &amp; NIM</span>
          </div>
          <h1>Meet <span class="serif">VexAI v1 Chat</span> for rapid incident triage</h1>
          <p class="hero-s__text">
            A standalone conversational demo built to showcase how reactive <strong>Rive</strong> state-machine animations pair with free-tier <strong>NVIDIA NeMo Agent Toolkit</strong>, <strong>NVIDIA NIM</strong>, and <strong>Nemotron</strong> reasoning workflows.
          </p>
          <div class="hero-s__buttons">
            <a class="btn-x btn-x--accent" href="#vexai-sandbox">Try Interactive Chat</a>
            <a class="btn-x btn-x--ghost" href="{{ route('home') }}">Back to Torvexsa</a>
          </div>
        </div>

        <div class="vex-orb-wrap">
          <div class="vex-orb" id="vexOrb" aria-hidden="true"></div>
          <div style="margin-top:18px;text-align:center;">
            <span class="pill" id="vexOrbState" style="background:rgba(255,255,255,0.12);color:#C9B5FF;">Rive State: Idle · Listening</span>
            <p style="margin:8px 0 0;font-size:13px;color:rgba(255,255,255,0.72);">Reactive visual state machine synced to inference stages</p>
          </div>
        </div>
      </div>
    </section>

    <section class="sec sec--surface" id="vexai-sandbox">
      <div class="wrap">
        <div class="sec-head">
          <div>
            <span class="eyebrow">Interactive Demo</span>
            <h2>Test <span class="serif grad-text">VexAI v1 Chat</span></h2>
          </div>
          <p>Select a scenario below or enter a reliability prompt to preview the NeMo Agent Toolkit + Nemotron response flow.</p>
        </div>

        <div class="vex-chat-box">
          <div class="vex-prompts">
            <button class="vex-prompt-btn" type="button" data-prompt="Analyze INC-4092 Edge API Gateway latency spike">Analyze INC-4092 latency spike</button>
            <button class="vex-prompt-btn" type="button" data-prompt="Summarize last 24h deployments and config changes">Summarize 24h deployments</button>
            <button class="vex-prompt-btn" type="button" data-prompt="Draft post-incident timeline for Primary Ledger DB">Draft post-incident timeline</button>
          </div>

          <div class="vex-messages" id="vexMessages">
            <div class="vex-msg vex-msg--bot">
              <strong>VexAI v1:</strong> Hello! I’m VexAI v1, Torvexsa’s incident intelligence demo assistant. Pick a prompt above or ask about service reliability, incident triage, or deployment correlation.
            </div>
          </div>

          <form id="vexForm" style="display:flex;gap:10px;">
            <input id="vexInput" type="text" placeholder="Ask VexAI v1 about an incident or service..." required
              style="flex:1;padding:12px 14px;border-radius:12px;border:1px solid var(--line-strong);font-family:inherit;font-size:14px;">
            <button class="btn-x btn-x--accent" type="submit">Send</button>
          </form>
        </div>
      </div>
    </section>

    <section class="sec" id="sdk-stack">
      <div class="wrap">
        <div class="sec-head sec-head--center">
          <span class="eyebrow">Free &amp; Accessible SDKs</span>
          <h2>Architecture behind <span class="serif grad-text">VexAI v1 Chat</span></h2>
        </div>

        <div class="industries">
          <article class="industry">
            <div class="industry__top"><span class="ico ico--c1">NA</span><span class="pill">Free Open SDK</span></div>
            <div>
              <h3>NeMo Agent Toolkit</h3>
              <p>Orchestrates multi-step tool calls, prompt evaluation, and structured incident reasoning traces.</p>
              <span class="industry__stat">Agent Orchestration</span>
            </div>
          </article>
          <article class="industry">
            <div class="industry__top"><span class="ico ico--c4">IM</span><span class="pill">Free Dev Tier</span></div>
            <div>
              <h3>NVIDIA NIM + Nemotron</h3>
              <p>Low-latency OpenAI-compatible inference endpoints for Nemotron language and reasoning models.</p>
              <span class="industry__stat">Inference API</span>
            </div>
          </article>
          <article class="industry">
            <div class="industry__top"><span class="ico ico--c2">RV</span><span class="pill">Free Runtime</span></div>
            <div>
              <h3>Rive State Machines</h3>
              <p>Lightweight interactive vector animations that transition smoothly between Idle, Thinking, and Speaking states.</p>
              <span class="industry__stat">Interactive UI</span>
            </div>
          </article>
        </div>

        <p class="nvidia-note">
          <strong>Showcase Note:</strong> VexAI v1 Chat is an independent demo showcase separate from Torvexsa’s core Laravel + MySQL operations dashboard.
        </p>
      </div>
    </section>
  </main>

  <footer class="footer" style="padding:36px 0;">
    <div class="wrap" style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;">
      <div>
        <strong style="color:#fff;">Torvexsa</strong>
        <span style="font-size:13px;color:rgba(255,255,255,0.68);margin-left:10px;">VexAI v1 Chat Demo · https://torvexsa.net</span>
      </div>
      @include('components.social-links')
    </div>
  </footer>

  <script>
    const responses = {
      'Analyze INC-4092 Edge API Gateway latency spike':
        '<strong>[NeMo Trace → Nemotron]</strong> INC-4092 (SEV-2) on <em>Edge API Gateway</em> correlated with deployment <code>v4.18.2</code> and OCSP stapling cache timeout. Recommended action: verify edge pod drain and monitor p99 below 120ms.',
      'Summarize last 24h deployments and config changes':
        '<strong>[NeMo Trace → NIM]</strong> 2 operational events logged in the past 24h: (1) <code>Edge API Gateway v4.18.2</code> rollout in us-west-2, (2) <code>CFG-882</code> PgBouncer max_client_conn tuned to 250 on Primary Ledger DB.',
      'Draft post-incident timeline for Primary Ledger DB':
        '<strong>[NeMo Trace → Nemotron]</strong> 11:40 UTC: Replica lag crossed 1.8s (ALT-DB-3104). 11:44 UTC: Acknowledged by Aarav Nair. 11:54 UTC: Analytical read batch throttled; lag stabilized under 200ms.'
    };

    const msgs = document.getElementById('vexMessages');
    const orb = document.getElementById('vexOrb');
    const orbState = document.getElementById('vexOrbState');
    const input = document.getElementById('vexInput');

    function runPrompt(text) {
      if (!text.trim()) return;
      const userDiv = document.createElement('div');
      userDiv.className = 'vex-msg vex-msg--user';
      userDiv.textContent = text;
      msgs.appendChild(userDiv);

      orb.classList.add('is-thinking');
      orbState.textContent = 'Rive State: Thinking (NeMo + NIM)...';

      setTimeout(() => {
        orb.classList.remove('is-thinking');
        orbState.textContent = 'Rive State: Idle · Ready';
        const botDiv = document.createElement('div');
        botDiv.className = 'vex-msg vex-msg--bot';
        botDiv.innerHTML = '<strong>VexAI v1:</strong> ' + (responses[text] ||
          '<strong>[NeMo Trace → Nemotron]</strong> Analyzed query against Torvexsa service registry & incident history. All Tier-1 services in <code>us-west-2</code> report 99.98% average uptime.');
        msgs.appendChild(botDiv);
        msgs.scrollTop = msgs.scrollHeight;
      }, 550);
    }

    document.querySelectorAll('.vex-prompt-btn').forEach(btn => {
      btn.addEventListener('click', () => runPrompt(btn.dataset.prompt));
    });

    document.getElementById('vexForm').addEventListener('submit', (e) => {
      e.preventDefault();
      const val = input.value;
      input.value = '';
      runPrompt(val);
    });
  </script>
</body>
</html>
