<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>@yield('title', 'Sarah Store')</title>
  <meta name="description" content="@yield('meta_description','Sarah Store pages')">
  <meta name="theme-color" content="#0b1220">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{
      --bg:#f5f7fb; --ink:#0b1220; --muted:rgba(11,18,32,.70);
      --card:22px; --ring:rgba(0,0,0,.06);
      --shadow:0 14px 36px rgba(11,18,32,.10);
      --shadow2:0 10px 24px rgba(11,18,32,.08);
    }
    body{ background:var(--bg); color:var(--ink); }
    .rounded-xxl{ border-radius:var(--card); }
    .ring{ border:1px solid var(--ring); }
    .shadow-soft{ box-shadow:var(--shadow); }
    .shadow-soft-2{ box-shadow:var(--shadow2); }
    .muted{ color:var(--muted); }
    .topbar{
      background: radial-gradient(1200px 400px at 10% 0%, rgba(124,58,237,.22), transparent 40%),
                  radial-gradient(1000px 500px at 85% 0%, rgba(59,130,246,.18), transparent 45%),
                  linear-gradient(180deg,#0b1220 0%,#0b1220 70%,rgba(11,18,32,0) 100%);
      color:#fff;
    }
    .brand-dot{ width:10px;height:10px;border-radius:999px;background:#22c55e;display:inline-block;margin-right:8px; box-shadow:0 0 0 6px rgba(34,197,94,.18); }
    .nav-blur{
      position: sticky; top:0; z-index:999;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      background: rgba(245,247,251,.78);
      border-bottom: 1px solid var(--ring);
    }
    .btn-soft{
      border-radius: 14px;
      border: 1px solid var(--ring);
      background: rgba(255,255,255,.75);
      padding: 10px 12px;
    }
    .btn-cta{
      border-radius: 14px;
      padding: 10px 12px;
      font-weight: 600;
    }
    .hero-mini{
      border-radius: var(--card);
      background: rgba(255,255,255,.78);
      border: 1px solid var(--ring);
      box-shadow: var(--shadow2);
    }
    .page-card{
      border-radius: var(--card);
      background: rgba(255,255,255,.90);
      border: 1px solid var(--ring);
      box-shadow: var(--shadow2);
    }
    .kicker{ font-size: 12px; letter-spacing: .06em; text-transform: uppercase; color: rgba(255,255,255,.78); }
    .footer{ color: rgba(11,18,32,.60); font-size: 12px; }
    a{ text-decoration:none; }
    .content p{ color: var(--muted); line-height: 1.65; }
    .content strong{ color: rgba(11,18,32,.92); }
    .callout{
      border-radius: 16px;
      border: 1px solid var(--ring);
      background: rgba(245,247,251,.65);
      padding: 12px;
    }
  </style>
</head>
<body>

  <!-- Topbar -->
  <div class="topbar">
    <div class="container py-3">
      <div class="d-flex align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-2">
          <span class="brand-dot"></span>
          <div>
            <div class="fw-semibold">Sarah Store</div>
            <div class="small opacity-75">Curated picks • Mobile-first</div>
          </div>
        </div>
        <div class="text-end">
          <div class="kicker">Updated</div>
          <div class="fw-semibold small">{{ date('M d, Y') }}</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Sticky Nav -->
  <div class="nav-blur">
    <div class="container py-2 d-flex align-items-center justify-content-between gap-2">
      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-soft btn-sm" href="/">Home</a>
        <a class="btn btn-soft btn-sm" href="/about">About</a>
        <a class="btn btn-soft btn-sm" href="/privacy">Privacy</a>
        <a class="btn btn-soft btn-sm" href="/contact">Contact</a>
      </div>
      <a class="btn btn-primary btn-sm btn-cta" href="/">Back to Landing</a>
    </div>
  </div>

  <main class="container py-4">
    <!-- Mini hero -->
    <div class="hero-mini p-4 rounded-xxl shadow-soft-2 mb-3">
      <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
        <div>
          <div class="text-muted small">@yield('kicker','INFO')</div>
          <h1 class="h4 mb-1">@yield('page_title','Page')</h1>
          <div class="muted">@yield('page_subtitle','')</div>
        </div>
        <div class="text-md-end">
          <span class="badge text-bg-warning">Disclosure</span>
          <div class="small muted mt-2">
            As an Amazon Associate, we earn from qualifying purchases.
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="page-card p-4 rounded-xxl shadow-soft-2">
      <div class="content">
        @yield('content')
      </div>

      <hr class="my-4">

      <div class="d-flex flex-column flex-sm-row gap-2 justify-content-between align-items-start">
        <div class="footer">
          <strong>Disclosure:</strong> As an Amazon Associate, we earn from qualifying purchases.
        </div>
        <a class="btn btn-outline-dark btn-sm btn-cta" href="/">Back to Home</a>
      </div>
    </div>

    <div class="text-center footer py-4">
      © {{ date('Y') }} Sarah Store • Actions happen on Amazon
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
