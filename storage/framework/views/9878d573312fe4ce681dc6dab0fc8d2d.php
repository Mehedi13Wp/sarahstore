<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin — Sarah Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{ background:#0b1220; }
    .app-shell{
      min-height:100vh;
      background:
        radial-gradient(900px 420px at 10% 0%, rgba(99,102,241,.18), transparent 55%),
        radial-gradient(900px 520px at 90% 0%, rgba(236,72,153,.16), transparent 60%),
        linear-gradient(180deg, #0b1220 0%, #0f172a 60%, #0b1220 100%);
    }
    .topbar{
      position: sticky; top:0; z-index: 1030;
      background: rgba(15,23,42,.72);
      border-bottom: 1px solid rgba(255,255,255,.08);
      backdrop-filter: blur(14px);
    }
    .brand-dot{
      width:10px;height:10px;border-radius:999px;background:#22c55e;display:inline-block;
      box-shadow:0 0 0 6px rgba(34,197,94,.14);
      margin-right:10px;
    }
    .cardx{
      background: rgba(255,255,255,.06);
      border: 1px solid rgba(255,255,255,.10);
      border-radius: 18px;
      box-shadow: 0 16px 40px rgba(0,0,0,.28);
    }
    .text-muted2{ color: rgba(234,240,255,.68) !important; }
    .sidebar{
      background: rgba(15,23,42,.62);
      border: 1px solid rgba(255,255,255,.08);
      backdrop-filter: blur(14px);
      border-radius: 18px;
      padding: 14px;
      position: sticky;
      top: 86px;
    }
    .nav-linkx{
      color: rgba(234,240,255,.82);
      border-radius: 14px;
      padding: 10px 12px;
      border: 1px solid transparent;
      display:block;
      text-decoration:none;
    }
    .nav-linkx:hover{
      background: rgba(255,255,255,.06);
      border-color: rgba(255,255,255,.10);
      color: rgba(234,240,255,.92);
    }
    .nav-linkx.active{
      background: rgba(255,255,255,.10);
      border-color: rgba(255,255,255,.14);
      color: #fff;
    }
    .pill{
      display:inline-flex;align-items:center;gap:8px;
      padding: 8px 10px;border-radius:999px;
      border:1px solid rgba(255,255,255,.10);
      background: rgba(255,255,255,.06);
      color: rgba(234,240,255,.78);
      font-size: 12px;
    }
    .menu-title{
      font-size:12px;
      color: rgba(234,240,255,.62);
      margin: 10px 0 6px;
      letter-spacing:.2px;
      text-transform: uppercase;
    }
  </style>
</head>

<body class="app-shell">

  <!-- TOPBAR -->
  <div class="topbar py-3">
    <div class="container d-flex align-items-center justify-content-between gap-2">
      <div class="d-flex align-items-center gap-2">
        <button class="btn btn-sm btn-outline-light d-lg-none" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
          ☰
        </button>

        <div class="d-flex align-items-center">
          <span class="brand-dot"></span>
          <div>
            <div class="fw-bold text-white">Sarah Store</div>
            <div class="text-muted2" style="font-size:12px;">Admin Panel</div>
          </div>
        </div>
      </div>

      <div class="d-flex align-items-center gap-2">
        <span class="pill d-none d-md-inline-flex">Secure Login ✅</span>
        <a href="<?php echo e(route('home')); ?>" class="btn btn-sm btn-outline-light">View Site</a>

        <form method="POST" action="<?php echo e(route('logout')); ?>" class="m-0">
          <?php echo csrf_field(); ?>
          <button class="btn btn-sm btn-light">Logout</button>
        </form>
      </div>
    </div>
  </div>

  <div class="container py-3">
    <div class="row g-3">

      <!-- SIDEBAR (desktop) -->
      <div class="col-lg-3 d-none d-lg-block">
        <div class="sidebar">
          <div class="fw-bold text-white mb-1">Menu</div>
          <div class="text-muted2 mb-3" style="font-size:12px;">Step by step features</div>

          <div class="menu-title">Core</div>
          <nav class="d-grid gap-2">
            <?php if(\Illuminate\Support\Facades\Route::has('dashboard')): ?>
              <a class="nav-linkx <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                🏠 Dashboard
              </a>
            <?php endif; ?>

            <a class="nav-linkx <?php echo e(request()->routeIs('admin.products.create') ? 'active' : ''); ?>" href="<?php echo e(route('admin.products.create')); ?>">
              ➕ Add Product
            </a>

            <?php if(\Illuminate\Support\Facades\Route::has('admin.products.index')): ?>
              <a class="nav-linkx <?php echo e(request()->routeIs('admin.products.index') ? 'active' : ''); ?>" href="<?php echo e(route('admin.products.index')); ?>">
                📦 Product List
              </a>
            <?php else: ?>
              <a class="nav-linkx" href="#" onclick="alert('Product List next step'); return false;">
                📦 Product List (Coming)
              </a>
            <?php endif; ?>

            
            <a class="nav-linkx" href="<?php echo e(route('dashboard')); ?>">
              📊 Visitors
            </a>
          </nav>

          <div class="menu-title">SEO</div>
          <nav class="d-grid gap-2">
            <a class="nav-linkx <?php echo e(request()->routeIs('admin.seo.global') ? 'active' : ''); ?>"
               href="<?php echo e(route('admin.seo.global')); ?>">
              🌐 Global SEO
            </a>

            <a class="nav-linkx <?php echo e(request()->routeIs('admin.seo.products') ? 'active' : ''); ?>"
               href="<?php echo e(route('admin.seo.products')); ?>">
              🧩 Product SEO
            </a>
          </nav>

          <div class="menu-title">Other</div>
          <nav class="d-grid gap-2">
            <a class="nav-linkx" href="#" onclick="alert('Settings next step'); return false;">
              ⚙️ Settings (Coming)
            </a>
          </nav>

          <hr style="border-color: rgba(255,255,255,.10);">

          <div class="text-muted2" style="font-size:12px;">
            Mobile menu works from ☰ button.
          </div>
        </div>
      </div>

      <!-- MAIN -->
      <div class="col-12 col-lg-9">
        <?php if(isset($header)): ?>
          <div class="cardx p-3 mb-3 text-white">
            <?php echo e($header); ?>

          </div>
        <?php endif; ?>

        <div class="cardx p-3 text-white">
          <?php echo e($slot); ?>

        </div>
      </div>

    </div>
  </div>

  <!-- MOBILE SIDEBAR (offcanvas) -->
  <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="mobileSidebarLabel">Sarah Store — Menu</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="d-grid gap-2">

        <?php if(\Illuminate\Support\Facades\Route::has('dashboard')): ?>
          <a class="btn btn-outline-light text-start" href="<?php echo e(route('dashboard')); ?>">🏠 Dashboard</a>
        <?php endif; ?>

        <a class="btn btn-outline-light text-start" href="<?php echo e(route('admin.products.create')); ?>">➕ Add Product</a>

        <?php if(\Illuminate\Support\Facades\Route::has('admin.products.index')): ?>
          <a class="btn btn-outline-light text-start" href="<?php echo e(route('admin.products.index')); ?>">📦 Product List</a>
        <?php else: ?>
          <button class="btn btn-outline-light text-start" onclick="alert('Product List next step');">📦 Product List (Coming)</button>
        <?php endif; ?>

        <a class="btn btn-outline-light text-start" href="<?php echo e(route('dashboard')); ?>">📊 Visitors</a>

        <hr class="border-light opacity-25 my-2">

        <a class="btn btn-outline-light text-start" href="<?php echo e(route('admin.seo.global')); ?>">🌐 Global SEO</a>
        <a class="btn btn-outline-light text-start" href="<?php echo e(route('admin.seo.products')); ?>">🧩 Product SEO</a>

        <button class="btn btn-outline-light text-start" onclick="alert('Settings next step');">⚙️ Settings (Coming)</button>

        <a class="btn btn-outline-light text-start" href="<?php echo e(route('home')); ?>">🌐 View Site</a>

        <form method="POST" action="<?php echo e(route('logout')); ?>">
          <?php echo csrf_field(); ?>
          <button class="btn btn-light w-100">Logout</button>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH /storage/emulated/0/laravel/sarahstore/resources/views/layouts/app.blade.php ENDPATH**/ ?>