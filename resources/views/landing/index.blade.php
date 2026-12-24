<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Torvexsa — AI Cloud Reliability & Incident Intelligence Platform. Manage infrastructure services, incident records, operational events, and reliability trends in one structured workspace.">
  <title>Torvexsa — AI Cloud Reliability &amp; Incident Intelligence Platform</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Caveat:wght@600&family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="{{ asset('css/torvexsa.css') }}">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

  <!-- ===== Header ===== -->
  <header class="site-header">
    <div class="site-header__inner">
      <a class="brand" href="{{ route('home') }}" aria-label="Torvexsa home">
        <span class="brand__mark" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/>
            <path d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/>
          </svg>
        </span>
        Torvexsa
      </a>

      <nav class="menu" id="mainMenu" aria-label="Main navigation">
        <ul class="menu__list">
          <li><a class="menu__link is-active" href="#platform">Platform</a></li>
          <li><a class="menu__link" href="#capabilities">Capabilities</a></li>
          <li><a class="menu__link" href="#incident-lab">Incident Lab</a></li>
          <li><a class="menu__link" href="#nvidia-showcase">NVIDIA Stack</a></li>
          <li><a class="menu__link" href="{{ route('vexai.show') }}">VexAI v1</a></li>
          <li><a class="menu__link" href="#pricing">Pricing</a></li>
          <li><a class="menu__link" href="#faq">FAQ</a></li>
          <li><a class="menu__link" href="#contact">Contact</a></li>
        </ul>
      </nav>

      <div class="site-header__actions">
        <a class="menu__link" href="{{ route('login') }}">Dashboard</a>
        <a class="btn-x btn-x--accent site-header__cta" href="#contact">
          Request Demo
          <span class="btn-x__icon" aria-hidden="true">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M7 17L17 7M7 7h10v10"/></svg>
          </span>
        </a>
        <button class="menu-toggle" type="button" aria-label="Open menu" aria-controls="mainMenu" aria-expanded="false">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
      </div>
    </div>
  </header>

  <main id="main">
    <!-- ===== Hero Section ===== -->
    <section class="hero-s">
      <div class="hero-s__frame">
        <span class="hero-s__giant" aria-hidden="true">99.99%</span>

        <div class="hero-s__left">
          <div class="hero-s__meta">
            <span>AI Cloud Reliability &amp; Incident Intelligence</span>
            <span>Est. Nov 2023</span>
          </div>
          <h1>Keep cloud services <span class="serif">resilient,</span> traceable and calm 24/7</h1>
          <p class="hero-s__text">
            Torvexsa unifies service inventories, incident records, operational events, and reliability analytics inside one structured workspace—built for SRE, DevOps, and platform operations teams.
          </p>
          <div class="hero-s__buttons">
            <a class="btn-x btn-x--accent" href="#incident-lab">
              Explore Incident Lab
              <span class="btn-x__icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
              </span>
            </a>
            <a class="btn-x btn-x--ghost" href="#pricing">
              See Plans
              <span class="btn-x__icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
              </span>
            </a>
          </div>
          <div class="hero-s__trust">
            <div class="hero-s__avatars" aria-hidden="true">
              <span>TY</span><span>AN</span><span>SL</span><span>US</span>
            </div>
            <span>Founded by <b>Tharunika Yazhini</b> · Sri Lanka &amp; Los Angeles, USA</span>
          </div>
        </div>

        <!-- Hero Right Live Workspace Preview -->
        <div class="hero-s__stage">
          <div class="hero-s__card">
            <div class="hero-s__head">
              <h2 class="hero-s__label">Live Incident Feed</h2>
              <span class="hero-s__status"><span class="dot" aria-hidden="true"></span>{{ $stats['incidents'] }} Tracked</span>
            </div>
            <ul class="hero-s__inc-list">
              @forelse($incidents as $inc)
                <li>
                  <span class="sev-badge {{ $inc->status === 'resolved' ? 'sev-badge--resolved' : 'sev-badge--'.$inc->severity }}">
                    {{ $inc->incident_code }}
                  </span>
                  <div class="hero-s__inc-info">
                    <b>{{ $inc->title }}</b>
                    <span>{{ $inc->service?->name ?? 'Core Service' }} · {{ strtoupper($inc->severity) }} · {{ ucfirst($inc->status) }}</span>
                  </div>
                </li>
              @empty
                <li>
                  <span class="sev-badge sev-badge--resolved">INC-4092</span>
                  <div class="hero-s__inc-info">
                    <b>Edge API Gateway Latency Resolved</b>
                    <span>Production US-West · SEV-2 · Resolved</span>
                  </div>
                </li>
              @endforelse
            </ul>
          </div>

          <div class="hero-s__grid-2">
            <div class="hero-s__mini-stat">
              <small>Registered Services</small>
              <strong>{{ $stats['services'] }} Active</strong>
              <span class="pill">{{ $stats['environments'] }} Environments</span>
            </div>
            <div class="hero-s__mini-stat hero-s__mini-stat--dark">
              <small>On-Call Workspace</small>
              <strong>{{ $stats['teams'] }} Teams</strong>
              <div class="wave" aria-hidden="true">
                <span class="h-50"></span><span class="h-80"></span><span class="h-full"></span><span class="h-35"></span><span class="h-65"></span><span class="h-full"></span><span class="h-50"></span>
              </div>
            </div>
          </div>
          <span class="hero-s__note" aria-hidden="true">structured SQL records, zero guesswork ↳</span>
        </div>
      </div>
    </section>

    <!-- ===== Centralized Workspace Hub (#platform) ===== -->
    <section class="sec sec--surface" id="platform">
      <div class="wrap">
        <div class="sec-head">
          <div>
            <span class="eyebrow">Centralized Workspace</span>
            <h2>One platform. <span class="serif grad-text">Every operational signal.</span></h2>
          </div>
          <p>Replace scattered spreadsheets, chat threads, and siloed alert logs with a single source of truth for cloud reliability.</p>
        </div>

        <div class="omni">
          <div class="omni__side">
            <div class="omni__ch">
              <span class="ico ico--c1">SV</span>
              <div>
                <h3>Service Registry</h3>
                <p>Owners, criticality &amp; dependencies</p>
              </div>
              <span class="omni__time">{{ $stats['services'] }} svc</span>
            </div>
            <div class="omni__ch">
              <span class="ico ico--c2">EV</span>
              <div>
                <h3>Environments</h3>
                <p>Production, Staging &amp; DR tiers</p>
              </div>
              <span class="omni__time">{{ $stats['environments'] }} env</span>
            </div>
            <div class="omni__ch">
              <span class="ico ico--c3">IC</span>
              <div>
                <h3>Infra Components</h3>
                <p>Compute, DB clusters &amp; queues</p>
              </div>
              <span class="omni__time">mapped</span>
            </div>
          </div>

          <div class="omni__agent">
            <div class="omni__head">
              <span class="omni__avatar" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/></svg>
              </span>
              <div>
                <b>Torvexsa Core</b>
                <span class="omni__online"><span class="dot" aria-hidden="true"></span>Laravel + SQL Reliability Engine</span>
              </div>
            </div>
            <span class="omni__label">Structured Domain Entities</span>
            <ul class="omni__kb">
              <li>Service Inventory</li>
              <li>Incident Lifecycles</li>
              <li>Deployment Events</li>
              <li>Audit History</li>
            </ul>
            <div class="omni__stats">
              <div><b>100%</b>Traceable Ownership</div>
              <div><b>RBAC</b>Role-Based Access</div>
            </div>
          </div>

          <div class="omni__side">
            <div class="omni__ch">
              <span class="ico ico--c5">IN</span>
              <div>
                <h3>Incident Records</h3>
                <p>Severity, responders &amp; resolution</p>
              </div>
              <span class="omni__time">{{ $stats['incidents'] }} rec</span>
            </div>
            <div class="omni__ch">
              <span class="ico ico--c4">OP</span>
              <div>
                <h3>Operational Events</h3>
                <p>Deployments &amp; config changes</p>
              </div>
              <span class="omni__time">logged</span>
            </div>
            <div class="omni__ch">
              <span class="ico ico--c6">RP</span>
              <div>
                <h3>Reliability Reports</h3>
                <p>MTTR, SLA &amp; recurring trends</p>
              </div>
              <span class="omni__time">export</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== Core Capabilities 6-Card Bento (#capabilities) ===== -->
    <section class="sec" id="capabilities">
      <div class="wrap">
        <div class="sec-head sec-head--center">
          <span class="eyebrow">Core Capabilities</span>
          <h2>Built for <span class="serif grad-text">reliability teams,</span> engineered for clarity</h2>
        </div>

        <div class="fx">
          <article class="fx__card">
            <span class="fx__num">01</span>
            <div class="fx__ui">
              <div class="fx-chip-row">
                <span class="fx-chip is-on">Edge API Gateway</span>
                <span class="fx-chip">Tier-1</span>
                <span class="fx-chip">Platform SRE</span>
                <span class="fx-chip">99.99%</span>
              </div>
              <small>Dependency: Auth Token Service → Redis Cluster</small>
            </div>
            <h3>Service &amp; Infrastructure Registry</h3>
            <p>Catalog applications, environments, components, ownership, criticality, and dependency notes in one place.</p>
          </article>

          <article class="fx__card">
            <span class="fx__num">02</span>
            <div class="fx__ui">
              <div class="fx-chip-row">
                <span class="fx-chip is-on">us-west-2</span>
                <span class="fx-chip">eu-central-1</span>
                <span class="fx-chip">Production</span>
                <span class="fx-chip">Staging</span>
                <span class="fx-chip">DR</span>
              </div>
            </div>
            <h3>Multi-Environment Topology</h3>
            <p>Organize infrastructure services by environment, responsible team, operational status, and service category.</p>
          </article>

          <article class="fx__card fx__card--dark">
            <span class="fx__num">03</span>
            <div class="fx__ui">
              <div class="fx-stage-pills">
                <span>1. Open</span>
                <span>2. Investigating</span>
                <span class="is-picked">3. Identified ✓</span>
                <span>4. Resolved</span>
              </div>
            </div>
            <h3>Incident &amp; Alert Lifecycle</h3>
            <p>Register incidents with alert references, severity levels, assigned responders, investigation notes, and post-incident records.</p>
          </article>

          <article class="fx__card">
            <span class="fx__num">04</span>
            <div class="fx__ui">
              <div class="fx-chip-row">
                <span class="fx-chip is-on">v4.18.2 Rollout</span>
                <span class="fx-chip">CFG-882 Pool Tune</span>
                <span class="fx-chip">Maintenance</span>
              </div>
              <small>Correlated directly with service &amp; incident history</small>
            </div>
            <h3>Operational Event Records</h3>
            <p>Maintain structured logs of deployments, maintenance windows, configuration changes, and availability observations.</p>
          </article>

          <article class="fx__card">
            <span class="fx__num">05</span>
            <div class="fx__ui">
              <div class="fx-chip-row">
                <span class="fx-chip">Admin</span>
                <span class="fx-chip is-on">Responder</span>
                <span class="fx-chip">Engineer</span>
                <span class="fx-chip">Service Owner</span>
              </div>
              <small>Every assignment &amp; status change recorded in audit_logs</small>
            </div>
            <h3>Access Control &amp; Audit History</h3>
            <p>Enforce role-based permissions and preserve immutable activity histories for incident updates and administrative actions.</p>
          </article>

          <article class="fx__card">
            <span class="fx__num">06</span>
            <div class="fx__ui">
              <div class="fx-bar">
                <span class="is-pos"></span>
                <span class="is-neu"></span>
                <span class="is-neg"></span>
              </div>
              <small>Resolved 72% · Monitoring 20% · Active 8%</small>
            </div>
            <h3>Incident Intelligence &amp; Reporting</h3>
            <p>Analyze incident volumes by service, severity, and period—and generate downloadable operational review reports.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- ===== Capability Marquee Ribbon ===== -->
    <div class="task-marquee" aria-hidden="true">
      <div class="marquee">
        <div class="marquee__track">
          <span class="task-chip">◆ Service &amp; Infrastructure Registry</span>
          <span class="task-chip">◆ Incident Lifecycle Tracking</span>
          <span class="task-chip">◆ Operational Event History</span>
          <span class="task-chip">◆ Role-Based Access Control</span>
          <span class="task-chip">◆ Audit &amp; Resolution Logs</span>
          <span class="task-chip">◆ Reliability Trend Reports</span>
        </div>
        <div class="marquee__track">
          <span class="task-chip">◆ Service &amp; Infrastructure Registry</span>
          <span class="task-chip">◆ Incident Lifecycle Tracking</span>
          <span class="task-chip">◆ Operational Event History</span>
          <span class="task-chip">◆ Role-Based Access Control</span>
          <span class="task-chip">◆ Audit &amp; Resolution Logs</span>
          <span class="task-chip">◆ Reliability Trend Reports</span>
        </div>
      </div>
    </div>

    <!-- ===== Interactive Incident Intelligence Showcase (#incident-lab) ===== -->
    <section class="sec sec--surface" id="incident-lab">
      <div class="wrap">
        <div class="sec-head">
          <div>
            <span class="eyebrow">Incident Intelligence</span>
            <h2>Inspect a full <span class="serif grad-text">incident timeline</span></h2>
          </div>
          <p>See how Torvexsa connects alert references, responder notes, operational events, and root-cause summaries.</p>
        </div>

        <div class="vplay">
          <div class="vplay__stage">
            <span class="vplay__giant" aria-hidden="true">TRACE</span>

            <div class="vplay__panel" id="inc-panel-1" role="tabpanel">
              <div class="vplay__top">
                <span class="pill">INC-4092 · SEV-2</span>
                <span class="vplay__rec"><span class="dot" aria-hidden="true"></span>Production · us-west-2</span>
              </div>
              <h3>Edge API Gateway p99 Latency Spike</h3>
              <p class="vplay__meta-line">Service: <b>Edge API Gateway</b> · Alert Ref: <span class="mono">ALT-GW-9921</span> · Commander: <b>Tharunika Yazhini</b></p>
              <div class="vplay__track">
                <button class="audio__play" type="button" aria-label="Replay incident timeline">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                </button>
                <div style="flex:1">
                  <span class="vplay__bar"><span></span></span>
                  <div class="vplay__time"><span>Detected 09:12 UTC</span><span>Resolved 09:32 UTC (20m MTTR)</span></div>
                </div>
              </div>
              <div class="vplay__lines">
                <p class="vplay__line"><b>Event Correlation</b>Linked to deployment <span class="mono">v4.18.2</span> and TLS OCSP cache refresh.</p>
                <p class="vplay__line vplay__line--ai"><b>Resolution</b>Rolled back OCSP stapling cache TTL and drained stale edge pods.</p>
              </div>
              <span class="audio__result">✓ Post-incident record &amp; audit trail archived</span>
            </div>

            <div class="vplay__panel" id="inc-panel-2" role="tabpanel" hidden>
              <div class="vplay__top">
                <span class="pill">INC-4093 · SEV-3</span>
                <span class="vplay__rec"><span class="dot dot--warn" aria-hidden="true"></span>Production · us-west-2</span>
              </div>
              <h3>Primary Ledger DB Replica Lag</h3>
              <p class="vplay__meta-line">Service: <b>Primary Ledger DB</b> · Alert Ref: <span class="mono">ALT-DB-3104</span> · Responder: <b>Aarav Nair</b></p>
              <div class="vplay__track">
                <button class="audio__play" type="button" aria-label="Replay incident timeline">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                </button>
                <div style="flex:1">
                  <span class="vplay__bar"><span></span></span>
                  <div class="vplay__time"><span>Detected 11:40 UTC</span><span>Monitoring 11:54 UTC</span></div>
                </div>
              </div>
              <div class="vplay__lines">
                <p class="vplay__line"><b>Observation</b>Read replica lag crossed 1.8s during scheduled analytics export.</p>
                <p class="vplay__line vplay__line--ai"><b>Mitigation</b>Throttled analytical read batch size; replica lag returned below 200ms.</p>
              </div>
              <span class="audio__result">✓ Configuration change CFG-882 logged</span>
            </div>

            <div class="vplay__panel" id="inc-panel-3" role="tabpanel" hidden>
              <div class="vplay__top">
                <span class="pill">INC-4094 · SEV-2</span>
                <span class="vplay__rec"><span class="dot dot--danger" aria-hidden="true"></span>Staging · eu-central-1</span>
              </div>
              <h3>Async Event Worker Queue Saturation</h3>
              <p class="vplay__meta-line">Service: <b>Async Event Worker</b> · Alert Ref: <span class="mono">ALT-WK-7780</span> · Responder: <b>Aarav Nair</b></p>
              <div class="vplay__track">
                <button class="audio__play" type="button" aria-label="Replay incident timeline">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                </button>
                <div style="flex:1">
                  <span class="vplay__bar"><span></span></span>
                  <div class="vplay__time"><span>Detected 14:05 UTC</span><span>Investigating</span></div>
                </div>
              </div>
              <div class="vplay__lines">
                <p class="vplay__line"><b>Context</b>Staging worker pool saturated following schema migration replay.</p>
                <p class="vplay__line vplay__line--ai"><b>Action</b>Responder assigned; consumer concurrency scaled for drain verification.</p>
              </div>
              <span class="audio__result">✓ Active investigation &amp; handoff notes live</span>
            </div>
          </div>

          <div class="vplay__side">
            <div class="vplay__list" role="tablist" aria-label="Incident examples">
              <button class="vplay__tab is-active" type="button" role="tab" aria-selected="true" aria-controls="inc-panel-1">
                <span class="vplay__num">01</span>
                <span class="vplay__tab-text"><b>Edge API Gateway Latency</b>Production · SEV-2</span>
                <span class="vplay__dur">20m</span>
              </button>
              <button class="vplay__tab" type="button" role="tab" aria-selected="false" aria-controls="inc-panel-2">
                <span class="vplay__num">02</span>
                <span class="vplay__tab-text"><b>Ledger DB Replica Lag</b>Production · SEV-3</span>
                <span class="vplay__dur">14m</span>
              </button>
              <button class="vplay__tab" type="button" role="tab" aria-selected="false" aria-controls="inc-panel-3">
                <span class="vplay__num">03</span>
                <span class="vplay__tab-text"><b>Event Worker Queue Spike</b>Staging · SEV-2</span>
                <span class="vplay__dur">Live</span>
              </button>
            </div>
            <div class="vplay__fact">
              <b>100%</b>
              <p>of incident ownership, response notes, and operational events preserved in structured SQL records.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== Before / After Comparison (#compare) ===== -->
    <section class="sec" id="compare">
      <div class="wrap">
        <div class="sec-head">
          <div>
            <span class="eyebrow">Operational Clarity</span>
            <h2>Why teams switch to <span class="serif grad-text">Torvexsa</span></h2>
          </div>
          <p>Eliminate fragmented incident spreadsheets and lost chat context across your engineering organization.</p>
        </div>

        <div class="cover">
          <div class="cover__head">
            <h3>Operational visibility across a 24-hour incident cycle</h3>
            <span class="pill">Centralized vs Fragmented</span>
          </div>
          <div class="cover__row">
            <span class="cover__who">Ad-hoc Chat &amp; Sheets</span>
            <div class="cover__bar"><span class="cover__seg--partial"></span></div>
            <b class="cover__total">38%</b>
          </div>
          <div class="cover__row">
            <span class="cover__who">Torvexsa Workspace</span>
            <div class="cover__bar"><span class="cover__seg--all">Full service, event &amp; audit traceability</span></div>
            <b class="cover__total">100%</b>
          </div>
        </div>

        <div class="duel">
          <article class="duel__item">
            <span class="duel__label">Context Lookup</span>
            <div class="duel__vals"><s>25 min</s><b>&lt;1s</b></div>
            <p>Service owners, dependencies, and recent deployments in one view.</p>
          </article>
          <article class="duel__item">
            <span class="duel__label">Audit Readiness</span>
            <div class="duel__vals"><s>Manual</s><b>100%</b></div>
            <p>Every assignment, severity change, and resolution note logged automatically.</p>
          </article>
          <article class="duel__item">
            <span class="duel__label">Onboarding</span>
            <div class="duel__vals"><s>Months</s><b>7 Days</b></div>
            <p>Structured rollout for services, teams, and incident workflows.</p>
          </article>
          <article class="duel__item duel__item--dark">
            <span class="duel__label">Lost History</span>
            <div class="duel__vals"><s>Frequent</s><b>0</b></div>
            <p>Permanent, searchable incident and reliability records.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- ===== NVIDIA Technical Showcase (#nvidia-showcase) ===== -->
    <section class="sec sec--surface" id="nvidia-showcase">
      <div class="wrap">
        <div class="sec-head sec-head--center">
          <span class="eyebrow">Technical Showcase</span>
          <h2>Positioned for the <span class="serif grad-text">NVIDIA AI ecosystem</span></h2>
          <p>Illustrating Torvexsa’s technical alignment with accelerated AI infrastructure, inference, and intelligent operational workflows.</p>
        </div>

        <div class="industries">
          <article class="industry">
            <div class="industry__top">
              <span class="ico ico--c2">NA</span>
              <span class="pill">Agent Workflows</span>
            </div>
            <div>
              <h3>NeMo Agent Toolkit</h3>
              <p>Framework for developing, profiling, and evaluating multi-step AI agent workflows across cloud operations.</p>
              <span class="industry__stat">Workflow Evaluation</span>
            </div>
          </article>

          <article class="industry">
            <div class="industry__top">
              <span class="ico ico--c1">NM</span>
              <span class="pill">Reasoning Models</span>
            </div>
            <div>
              <h3>NVIDIA Nemotron</h3>
              <p>Family of language and reasoning models designed for structured summarization and operational intelligence.</p>
              <span class="industry__stat">Language &amp; Reasoning</span>
            </div>
          </article>

          <article class="industry">
            <div class="industry__top">
              <span class="ico ico--c4">IM</span>
              <span class="pill">Microservices</span>
            </div>
            <div>
              <h3>NVIDIA NIM</h3>
              <p>Containerized inference microservices for deploying foundation models with enterprise-grade APIs.</p>
              <span class="industry__stat">Inference Microservices</span>
            </div>
          </article>

          <article class="industry">
            <div class="industry__top">
              <span class="ico ico--c3">TR</span>
              <span class="pill">Model Serving</span>
            </div>
            <div>
              <h3>NVIDIA Triton</h3>
              <p>High-throughput inference server for serving AI models across GPU and CPU cloud infrastructure.</p>
              <span class="industry__stat">Inference Server</span>
            </div>
          </article>

          <article class="industry">
            <div class="industry__top">
              <span class="ico ico--c5">RP</span>
              <span class="pill">Data Analytics</span>
            </div>
            <div>
              <h3>NVIDIA RAPIDS</h3>
              <p>GPU-accelerated data science and analytics libraries for large-scale incident pattern exploration.</p>
              <span class="industry__stat">Accelerated Analytics</span>
            </div>
          </article>

          <article class="industry">
            <div class="industry__top">
              <span class="ico ico--c6">TX</span>
              <span class="pill">Core Application</span>
            </div>
            <div>
              <h3>Laravel + SQL Backbone</h3>
              <p>Torvexsa’s production web application runs on PHP/Laravel and MySQL for deterministic, auditable reliability records.</p>
              <span class="industry__stat">Production Core</span>
            </div>
          </article>
        </div>

        <p class="nvidia-note">
          <strong>Technical Positioning Note:</strong> NeMo Agent Toolkit, Nemotron, NIM, Triton, and RAPIDS are presented exclusively as a technical showcase for AI infrastructure positioning and awareness, and are not deployed as runtime dependencies inside the core Torvexsa web application.
        </p>
        <div style="text-align:center;margin-top:20px;">
          <a class="btn-x btn-x--accent" href="{{ route('vexai.show') }}">Explore VexAI v1 Chat Demo</a>
        </div>
      </div>
    </section>

    <!-- ===== Stats Band ===== -->
    <section class="sec--tight" aria-label="Platform highlights">
      <div class="wrap">
        <div class="stats-band">
          <div class="stat"><span class="stat__num">99.99%</span>Service Reliability Focus</div>
          <div class="stat"><span class="stat__num">&lt;1s</span>SQL Record Lookup</div>
          <div class="stat"><span class="stat__num">100%</span>Role-Based Audit Trail</div>
          <div class="stat"><span class="stat__num">7 Days</span>Structured Rollout</div>
        </div>
      </div>
    </section>

    <!-- ===== 3-Step Launch Journey ===== -->
    <section class="sec" id="launch">
      <div class="wrap">
        <div class="sec-head">
          <div>
            <span class="eyebrow">Implementation</span>
            <h2>Structured in days, <span class="serif grad-text">not quarters</span></h2>
          </div>
          <p>Go from fragmented spreadsheets to a governed cloud reliability workspace in three clear steps.</p>
        </div>

        <div class="journey--3">
          <article class="journey__step">
            <div class="journey__top"><span class="journey__num">01</span><span class="pill">Day 1–2</span></div>
            <h3>Register Services &amp; Teams</h3>
            <p>Define environments, infrastructure components, criticality tiers, and responsible owners.</p>
          </article>
          <article class="journey__step">
            <div class="journey__top"><span class="journey__num">02</span><span class="pill">Day 3–5</span></div>
            <h3>Track Incidents &amp; Events</h3>
            <p>Log incidents, alert references, responder assignments, deployments, and configuration changes.</p>
          </article>
          <article class="journey__step journey__step--final">
            <div class="journey__top"><span class="journey__num">03</span><span class="pill">Day 6–7</span></div>
            <h3>Analyze &amp; Export Reports</h3>
            <p>Review reliability trends, recurring incident categories, and downloadable SLA summaries.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- ===== Leadership & Governance Spotlight ===== -->
    <section class="sec pt-0">
      <div class="wrap">
        <div class="spot">
          <div class="spot__media">
            <span class="spot__sticker">Founded 07 Nov 2023</span>
            <div class="spot__tag">
              <b>Tharunika Yazhini</b>
              Founder · Torvexsa
            </div>
            <p style="margin:14px 0 0;font-size:14px;color:rgba(255,255,255,0.82)">
              Operating globally through Torvexsa Digital Solutions (Pvt) Ltd (Sri Lanka) and Torvexsa Digital Solutions Inc. (USA).
            </p>
          </div>

          <div>
            <blockquote class="spot__quote">
              “Reliability improves when every service has a clear owner, every incident has a structured record, and every team shares the same history.”
            </blockquote>
            <div class="spot__facts">
              <div><b>SL + USA</b>Dual presence</div>
              <div><b>RBAC</b>Access control</div>
              <div><b>SLA</b>Exportable reports</div>
            </div>
          </div>

          <div class="spot__more">
            <figure class="spot__mini">
              <blockquote>“Having deployments and incidents side-by-side cut our post-incident review prep in half.”</blockquote>
              <figcaption>Platform SRE Lead · Enterprise Cloud</figcaption>
            </figure>
            <figure class="spot__mini">
              <blockquote>“Audit logs and service ownership metadata finally gave leadership clear visibility.”</blockquote>
              <figcaption>VP of Infrastructure · SaaS Operations</figcaption>
            </figure>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== Pricing Section (#pricing) ===== -->
    <section class="sec sec--surface" id="pricing">
      <div class="wrap">
        <div class="sec-head sec-head--center">
          <span class="eyebrow">Subscription Plans</span>
          <h2>Plans that <span class="serif grad-text">scale with your fleet</span></h2>
          <p>Structured around registered services, team members, and operational reporting needs.</p>
        </div>

        <div class="bill" data-billing>
          <div class="bill__switch" role="group" aria-label="Billing period">
            <button class="is-active" type="button" aria-pressed="true" data-period="month">Monthly</button>
            <button type="button" aria-pressed="false" data-period="year">Yearly</button>
          </div>
          <span class="bill__note">save 2 months yearly</span>
        </div>

        <div class="tiers">
          <article class="tier">
            <div class="tier__top"><h3>Starter</h3><span>For growing DevOps teams</span></div>
            <div class="tier__price"><span data-month="$199" data-year="$166">$199</span><small>/mo</small></div>
            <span class="tier__billed" data-month="Billed monthly" data-year="Billed $1,990 yearly">Billed monthly</span>
            <ul class="tier__list">
              <li>✓ Up to 25 registered services</li>
              <li>✓ Up to 10 responder seats</li>
              <li>✓ Incident &amp; operational event logs</li>
              <li>✓ Standard email support</li>
            </ul>
            <a class="btn-x btn-x--ghost" href="#contact">Get Started</a>
          </article>

          <article class="tier tier--hot">
            <span class="tier__sticker">Most popular</span>
            <div class="tier__top"><h3>Professional</h3><span>Expanded analytics &amp; history</span></div>
            <div class="tier__price"><span data-month="$499" data-year="$416">$499</span><small>/mo</small></div>
            <span class="tier__billed" data-month="Billed monthly" data-year="Billed $4,990 yearly">Billed monthly</span>
            <ul class="tier__list">
              <li>✓ Up to 150 registered services</li>
              <li>✓ Unlimited responder seats</li>
              <li>✓ Expanded reliability analytics &amp; SLA exports</li>
              <li>✓ Full audit history &amp; dependency mapping</li>
            </ul>
            <a class="btn-x btn-x--accent" href="#contact">Request Pro Demo</a>
          </article>

          <article class="tier">
            <div class="tier__top"><h3>Enterprise</h3><span>Advanced governance &amp; RBAC</span></div>
            <div class="tier__price"><span data-month="$999" data-year="$833">$999</span><small>/mo</small></div>
            <span class="tier__billed" data-month="Billed monthly" data-year="Billed $9,990 yearly">Billed monthly</span>
            <ul class="tier__list">
              <li>✓ Unlimited services &amp; environments</li>
              <li>✓ Multi-organization workspaces &amp; RBAC</li>
              <li>✓ Custom compliance &amp; incident reports</li>
              <li>✓ Dedicated onboarding &amp; support</li>
            </ul>
            <a class="btn-x btn-x--ghost" href="#contact">Contact Sales</a>
          </article>
        </div>
      </div>
    </section>

    <!-- ===== FAQ Section (#faq) ===== -->
    <section class="sec" id="faq">
      <div class="wrap">
        <div class="faq-grid">
          <div>
            <span class="eyebrow">FAQ</span>
            <h2>Questions, <span class="serif grad-text">answered</span></h2>
            <p>Everything engineering leaders ask before adopting Torvexsa.</p>
            <div class="ring">
              <b class="ring__name">Torvexsa Operations Desk</b>
              <span>Sri Lanka &amp; United States</span>
              <span class="ring__num">SL: +94 75 313 8691</span>
              <span class="ring__num">US: +1 253 349 9538</span>
              <a class="btn-x btn-x--accent" href="#contact">Schedule Walkthrough</a>
            </div>
          </div>

          <div class="ask">
            <div class="ask__body">
              <details class="ask__item" open>
                <summary>What does Torvexsa manage in the initial platform?</summary>
                <p>Torvexsa provides a centralized workspace for service and infrastructure inventories, incident lifecycle records, operational events (deployments, maintenance, config changes), reliability analytics, and role-based audit histories.</p>
              </details>
              <details class="ask__item">
                <summary>Does Torvexsa require live cloud agent installation to get started?</summary>
                <p>No. The core platform focuses on structured incident, service, and operational event management backed by a clean PHP/Laravel and SQL database—without requiring invasive infrastructure agents.</p>
              </details>
              <details class="ask__item">
                <summary>How are NVIDIA technologies used on this page?</summary>
                <p>NeMo Agent Toolkit, Nemotron, NIM, Triton, and RAPIDS are showcased exclusively for technical positioning within the AI infrastructure ecosystem, rather than as runtime components of the core web application.</p>
              </details>
              <details class="ask__item">
                <summary>What user roles does Torvexsa support?</summary>
                <p>Torvexsa supports role-based access control for Administrators, Engineers, Incident Responders, and Service Owners, with full activity logging.</p>
              </details>
              <details class="ask__item">
                <summary>How long does onboarding take?</summary>
                <p>Teams typically configure their service registry, environments, and incident workflows within 7 working days.</p>
              </details>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== CTA & Demo Request (#contact) ===== -->
    <section class="sec pt-0" id="contact">
      <div class="wrap">
        <div class="cta">
          <div>
            <span class="eyebrow" style="background:rgba(255,255,255,0.14);color:var(--hl);">Get Started</span>
            <h2>Bring calm to every <span class="serif">incident</span></h2>
            <p>Request a walkthrough of Torvexsa’s service registry, incident intelligence workspace, and reliability reporting.</p>
            <ul class="cta__perks">
              <li>✓ Structured SQL Workspace</li>
              <li>✓ Role-Based Access</li>
              <li>✓ 7-Day Onboarding</li>
            </ul>
          </div>

          <div class="cta__book">
            <h3>Request a Platform Demo</h3>
            <form action="{{ route('demo.store') }}" method="POST" data-ajax>
              @csrf
              <div class="form-grid">
                <div class="form-field">
                  <label for="demoName">Full Name *</label>
                  <input id="demoName" name="name" type="text" placeholder="Tharunika Yazhini" required>
                </div>
                <div class="form-field">
                  <label for="demoEmail">Work Email *</label>
                  <input id="demoEmail" name="email" type="email" placeholder="you@company.com" required>
                </div>
                <div class="form-field">
                  <label for="demoCompany">Company</label>
                  <input id="demoCompany" name="company" type="text" placeholder="Torvexsa Digital Solutions">
                </div>
                <div class="form-field">
                  <label for="demoPlan">Plan Interest</label>
                  <select id="demoPlan" name="plan_interest">
                    <option value="Professional">Professional ($499/mo)</option>
                    <option value="Starter">Starter ($199/mo)</option>
                    <option value="Enterprise">Enterprise ($999/mo)</option>
                  </select>
                </div>
                <div class="form-field form-field--full">
                  <label for="demoMsg">Operational Needs</label>
                  <textarea id="demoMsg" name="message" rows="2" placeholder="Tell us about your services, teams, or incident workflows..."></textarea>
                </div>
                @if(config('services.turnstile.site_key'))
                  <div class="form-field form-field--full">
                    <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
                  </div>
                @endif
                <div class="form-field form-field--full">
                  <button class="btn-x btn-x--accent" type="submit" style="justify-content:center;width:100%;">
                    Submit Demo Request
                  </button>
                </div>
              </div>
              <p class="form-msg" data-form-msg aria-live="polite"></p>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== Big Marquee ===== -->
    <a class="big-marquee" href="#contact" aria-label="Request a Torvexsa demo">
      <span class="marquee" aria-hidden="true">
        <span class="marquee__track"><span>Centralize your cloud reliability</span><span>◆</span><span>Request a Torvexsa demo</span><span>◆</span></span>
        <span class="marquee__track"><span>Centralize your cloud reliability</span><span>◆</span><span>Request a Torvexsa demo</span><span>◆</span></span>
      </span>
    </a>
  </main>

  <!-- ===== Footer ===== -->
  <footer class="footer">
    <div class="wrap">
      <div class="footer__top">
        <div>
          <a class="brand" href="{{ route('home') }}">
            <span class="brand__mark" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/></svg>
            </span>
            Torvexsa
          </a>
          <p style="font-size:14px;">
            AI Cloud Reliability &amp; Incident Intelligence Platform. Founded 07 November 2023 by <strong>Tharunika Yazhini</strong>.
          </p>
          <p style="font-size:13px;color:rgba(255,255,255,0.65);">
            <strong>Sri Lanka:</strong> Torvexsa Digital Solutions (Pvt) Ltd, 18, Lake Road, Batticaloa, Eastern Province, Sri Lanka · +94 75 313 8691<br>
            <strong>USA:</strong> Torvexsa Digital Solutions Inc., 350 South Grand Avenue, Los Angeles, CA 90071, USA · +1 253 349 9538
          </p>
        </div>

        <div>
          <h2 class="footer__title">Platform</h2>
          <ul class="footer__links">
            <li><a href="#platform">Workspace Hub</a></li>
            <li><a href="#capabilities">Capabilities</a></li>
            <li><a href="#incident-lab">Incident Lab</a></li>
            <li><a href="#nvidia-showcase">NVIDIA Showcase</a></li>
          </ul>
        </div>

        <div>
          <h2 class="footer__title">Company</h2>
          <ul class="footer__links">
            <li><a href="#pricing">Pricing</a></li>
            <li><a href="#faq">FAQ</a></li>
            <li><a href="#contact">Request Demo</a></li>
            <li><a href="https://torvexsa.net" target="_blank" rel="noopener">torvexsa.net</a></li>
          </ul>
        </div>

        <div>
          <h2 class="footer__title">Reliability Dispatch</h2>
          <p style="font-size:14px;">Receive product updates and incident intelligence notes.</p>
          <form action="{{ route('newsletter.store') }}" method="POST" data-ajax>
            @csrf
            <div class="footer__form">
              <label class="skip-link" for="newsEmail">Email address</label>
              <input id="newsEmail" type="email" name="email" placeholder="you@company.com" required>
              <button type="submit">Join</button>
            </div>
            @if(config('services.turnstile.site_key'))
              <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-size="compact" style="margin-top:8px;"></div>
            @endif
            <p class="form-msg" data-form-msg aria-live="polite"></p>
          </form>
        </div>
      </div>

      <div class="footer__word" aria-hidden="true">TORVEXSA</div>

      <div class="footer__bottom">
        <span>© {{ date('Y') }} Torvexsa Digital Solutions. All rights reserved.</span>
        <span>https://torvexsa.net</span>
      </div>
    </div>
  </footer>

  @if(config('services.turnstile.site_key'))
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
  @endif
  <script src="{{ asset('js/torvexsa.js') }}"></script>
</body>
</html>
