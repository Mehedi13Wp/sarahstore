<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  
  @php
    $seo = \App\Models\SeoSetting::pluck("value","key")->toArray();
    $homeTitle = $seo["home_title"] ?? "Sarah Store — Beauty Picks & Prime";
    $homeDesc  = $seo["home_description"] ?? "Premium beauty picks and Prime benefits. We do not sell products; actions happen on Amazon.";
    $ogImg     = $seo["home_og_image"] ?? "";
    $canonical = $seo["home_canonical"] ?? "";
    $noindex   = ($seo["home_noindex"] ?? "0") === "1";
  @endphp

  <title>{{ $homeTitle }}</title>
  <meta name="description" content="{{ $homeDesc }}">
  @if($noindex)
    <meta name="robots" content="noindex,nofollow">
  @else
    <meta name="robots" content="index,follow">
  @endif
  @if(!empty($canonical))
    <link rel="canonical" href="{{ $canonical }}">
  @endif
  <meta property="og:title" content="{{ $homeTitle }}">
  <meta property="og:description" content="{{ $homeDesc }}">
  @if(!empty($ogImg))
    <meta property="og:image" content="{{ $ogImg }}">
  @endif
<meta name="theme-color" content="#120a16">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/landing.css') }}">
</head>

<body>
  <div class="topbar">
    <div class="container py-3">
      <div class="d-flex align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
          <a href="/" class="logo-wrap">
            <img src="/images/logo.jpeg" alt="Sarah Store Logo">
          </a>
          <div>
            <div class="fw-semibold">Sarah Store</div>
            <div class="small muted">Beauty picks • Mobile-first</div>
          </div>
        </div>
        <div class="text-end">
          <div class="small muted">Updated</div>
          <div class="fw-semibold small">{{ date('M d, Y') }}</div>
        </div>
      </div>
    </div>
  </div>

  <div class="nav-blur">
    <div class="container py-2 d-flex align-items-center justify-content-between gap-2">
      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-soft btn-sm" href="https://amzn.to/4pNSxDN">Prime</a>
        <a class="btn btn-soft btn-sm" href="#picks">Beauty Picks</a>
        <a class="btn btn-soft btn-sm d-none d-sm-inline-block" href="#faq">FAQ</a>
      </div>
      <a class="btn btn-cta btn-sm" href="https://amzn.to/4pNSxDN">Amazon Prime Offer</a>
    </div>
  </div>

  <main class="container py-4">

    <div class="row g-3 align-items-stretch">
      <div class="col-lg-7">
        <div class="hero p-3 p-md-4">
          <div class="content">
            <div class="d-flex flex-column gap-3">
              <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="hero-badge"><span class="spark"></span> Premium Beauty Picks</span>
                <span class="hero-badge">Curated • Clean • Fast</span>
              </div>

              <div class="hero-title">Glow-ready picks + Prime benefits</div>
              <p class="hero-sub">
                We curate beauty & lifestyle recommendations and link you to Amazon.
                <strong>We do not sell products directly.</strong>
              </p>

              <div class="hero-video">
                <div class="ratio ratio-16x9">
                  <video
                    muted
                    autoplay
                    loop
                    playsinline
                    controls
                    preload="auto"
                    style="width:100%;height:100%;object-fit:cover;background:#000;"
                  >
                    <source src="{{ asset('videos/amazo_prime.mp4') }}" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                </div>
              </div>

              <div class="trust-row">
                <span class="trust"><span class="dot"></span> Clear Disclosure</span>
                <span class="trust"><span class="dot"></span> Secure on Amazon</span>
                <span class="trust"><span class="dot"></span> Mobile Optimized</span>
                <span class="trust"><span class="dot"></span> Clean UI</span>
              </div>

            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-5" id="prime">
        <div class="prime p-4 h-100 d-flex flex-column">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge text-bg-warning">Amazon Prime</span>
            <span class="small muted">Limited-time</span>
          </div>

          <h2 class="h4 mb-2" style="font-weight:900;">Prime Benefits</h2>
          <p class="muted mb-3">Fast delivery and member deals. Action happens on Amazon.</p>

          <a href="https://amzn.to/4pNSxDN" target="_blank" rel="nofollow noopener" class="btn btn-prime w-100">
            Amazon Prime Offer
          </a>

          <div class="small muted mt-2">
            <strong>Disclosure:</strong> As an Amazon Associate, we earn from qualifying purchases.
          </div>

          <div class="row g-2 mt-3">
            <div class="col-6"><div class="mini"><div class="fw-semibold">Fast Delivery</div><div class="small muted">Prime shipping</div></div></div>
            <div class="col-6"><div class="mini"><div class="fw-semibold">Deals</div><div class="small muted">Member offers</div></div></div>
            <div class="col-6"><div class="mini"><div class="fw-semibold">Cancel Anytime</div><div class="small muted">No stress</div></div></div>
            <div class="col-6"><div class="mini"><div class="fw-semibold">Trusted</div><div class="small muted">Amazon checkout</div></div></div>
          </div>

          <div class="mt-auto pt-3">
            <a href="#picks" class="btn btn-soft w-100">Browse Beauty Picks</a>
          </div>
        </div>
      </div>
    </div>

    <!-- BEAUTY PICKS -->
    <div id="picks" class="mt-3">
      <div class="section-head">
        <div>
          <h2>Top Beauty Picks</h2>
          <div class="sub">Live products from database (admin uploaded).</div>
        </div>
        <span class="pill"><span class="spark" style="box-shadow:none;"></span> Curated</span>
      </div>

      @php $rank = 1; @endphp

      <div class="row g-3 mt-1">
        @forelse(($products ?? []) as $p)
          <div class="col-6 col-md-4 col-lg-3">
            <div class="p-card">

              <div class="p-media">
                <div class="p-top">
                  <span class="badge-soft">● {{ $p->badge ?: 'Pick' }}</span>
                  <span class="rank">#{{ $rank }}</span>
                </div>

                @if(!empty($p->image_url))
                  <img
                    src="{{ $p->image_url }}"
                    alt="{{ $p->title }}"
                    loading="lazy"
                    referrerpolicy="no-referrer"
                    class="p-img"
                    onerror="this.style.display='none';"
                  >
                @endif
              </div>

              <div class="p-body d-flex flex-column">

                <h3 class="p-title clamp-2">{{ $p->title }}</h3>

                <!-- ✅ Details only (no amazon button inside) -->
                <details class="p-details">
                  <summary class="details-btn">▶ View Details</summary>

                  <div class="details-content">
                    <p class="p-note mt-2">
                      {{ !empty($p->summary) ? $p->summary : 'Affiliate product link. Purchase happens on Amazon.' }}
                    </p>

                    <div class="chips">
                      @foreach([$p->feature_1, $p->feature_2, $p->feature_3] as $c)
                        @if(!empty($c))
                          <span class="chip">{{ $c }}</span>
                        @endif
                      @endforeach
                    </div>
                  </div>
                </details>

                <!-- ✅ View on Amazon OUTSIDE details / under details -->
                <a href="{{ route('go', $p->id) }}" target="_blank" rel="nofollow noopener" class="p-btn mt-3">
                  View on Amazon
                </a>

                <div class="small muted mt-2">Affiliate disclosure applies.</div>

              </div>

            </div>
          </div>
          @php $rank++; @endphp

        @empty
          <div class="col-12">
            <div class="glass rounded-xxl p-4 text-center shadow-soft-2">
              <div class="fw-semibold">No products found</div>
              <div class="muted small mt-1">Go to admin → Add Product, then come back.</div>
            </div>
          </div>
        @endforelse
      </div>
    </div>

    <div class="faq p-4 mt-4" id="faq">
      <h2 class="h5 mb-3" style="font-weight:900;">FAQ</h2>

      <div class="accordion" id="faqAcc">
        <div class="accordion-item rounded-xxl overflow-hidden mb-2">
          <h2 class="accordion-header">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#f1">
              Do I purchase on Sarah Store?
            </button>
          </h2>
          <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
            <div class="accordion-body">
              No. Sarah Store only recommends. You complete purchase/action directly on Amazon.
            </div>
          </div>
        </div>

        <div class="accordion-item rounded-xxl overflow-hidden">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f2">
              Are links affiliate links?
            </button>
          </h2>
          <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
            <div class="accordion-body">
              Yes. As an Amazon Associate, we earn from qualifying purchases.
            </div>
          </div>
        </div>
      </div>

      <div class="footer mt-3">
        <strong>Disclosure:</strong> As an Amazon Associate, we earn from qualifying purchases.
      </div>
    </div>

    <footer class="text-center footer py-4">
      <div class="mb-2">
        <a class="me-3 text-decoration-underline" style="color:rgba(255,247,251,.70);" href="/about">About</a>
        <a class="me-3 text-decoration-underline" style="color:rgba(255,247,251,.70);" href="/privacy">Privacy</a>
        <a class="text-decoration-underline" style="color:rgba(255,247,251,.70);" href="/contact">Contact</a>
      </div>
      <div>© {{ date('Y') }} Sarah Store • Actions happen on Amazon</div>
    </footer>

  </main>

  <div class="sticky-cta d-lg-none">
    <div class="container py-3">
      <a href="https://amzn.to/4pNSxDN" class="btn btn-cta w-100">Amazon Prime Offer</a>
      <div class="text-center small muted mt-2">Opens Amazon • Disclosure shown above</div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/js/landing.js') }}"></script>
</body>
</html>
