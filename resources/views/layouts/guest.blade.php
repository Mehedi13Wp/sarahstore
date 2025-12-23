<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login — Sarah Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{ background: #f5f7fb; }
    .cardx{ border:1px solid rgba(0,0,0,.06); border-radius:18px; box-shadow:0 14px 30px rgba(0,0,0,.08); }
    .muted{ color: rgba(0,0,0,.55); }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-7 col-lg-5">
        <div class="text-center mb-3">
          <div class="fw-bold" style="font-size:22px;">Sarah Store</div>
          <div class="muted">Admin Login</div>
        </div>

        <div class="cardx bg-white p-4">
          {{ $slot }}
        </div>

        <div class="text-center mt-3 muted" style="font-size:12px;">
          © {{ date('Y') }} Sarah Store
        </div>
      </div>
    </div>
  </div>
</body>
</html>
