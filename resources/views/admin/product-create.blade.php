<x-app-layout>
  <x-slot name="header">
    <div class="d-flex align-items-center justify-content-between">
      <div>
        <div class="fw-bold text-white" style="font-size:18px; letter-spacing:.2px;">Add Product</div>
        <div class="text-white-50" style="font-size:12px;">Amazon-safe product entry • clean & mobile friendly</div>
      </div>
      <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-light">
        📦 Product List
      </a>
    </div>
  </x-slot>

  {{-- alerts --}}
  @if(session('success'))
    <div class="alert alert-success py-2 mb-3" style="border-radius:14px;">
      {{ session('success') }}
    </div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger py-2 mb-3" style="border-radius:14px;">
      <div class="fw-semibold mb-1">Please fix these:</div>
      <ul class="mb-0">
        @foreach($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <style>
    /* keep inside this page only */
    .p-card{
      border-radius:22px;
      border:1px solid rgba(255,255,255,.10);
      background:
        radial-gradient(900px 420px at 10% 0%, rgba(99,102,241,.16), transparent 55%),
        radial-gradient(900px 520px at 90% 0%, rgba(236,72,153,.14), transparent 60%),
        linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.03));
      box-shadow: 0 22px 55px rgba(0,0,0,.34);
      padding: 18px;
    }
    .p-label{
      font-size:12px;
      color: rgba(255,255,255,.68);
      margin-bottom: 6px;
    }
    .p-help{
      font-size:11px;
      color: rgba(255,255,255,.45);
      margin-top: 6px;
      line-height: 1.25;
    }
    .p-input, .p-select, .p-textarea{
      background: rgba(255,255,255,.92) !important;
      border: 1px solid rgba(15,23,42,.10) !important;
      border-radius: 14px !important;
      padding: 12px 12px !important;
      font-size: 14px !important;
      box-shadow: none !important;
    }
    .p-input:focus, .p-select:focus, .p-textarea:focus{
      border-color: rgba(99,102,241,.55) !important;
      box-shadow: 0 0 0 .18rem rgba(99,102,241,.18) !important;
    }
    .p-section-title{
      font-size:13px;
      color: rgba(255,255,255,.80);
      font-weight: 600;
      margin-bottom: 10px;
      letter-spacing:.2px;
    }
    .p-divider{
      height:1px;
      background: rgba(255,255,255,.10);
      margin: 14px 0;
    }
    .p-btn{
      border-radius: 14px;
      padding: 12px 14px;
      font-weight: 700;
    }
  </style>

  <div class="p-card">
    <div class="d-flex align-items-center justify-content-between mb-2">
      <div class="p-section-title mb-0">Product Information</div>
      <span class="badge text-bg-light" style="border-radius:999px;">Step 1</span>
    </div>

    <div class="p-divider"></div>

    <form method="POST" action="{{ route('admin.products.store') }}" class="row g-3">
      @csrf

      <!-- Title -->
      <div class="col-12">
        <label class="p-label">Product Title (exact Amazon)</label>
        <input name="title" type="text" class="form-control p-input"
               value="{{ old('title') }}"
               placeholder="Aquaphor Lip Repair Stick" required>
        <div class="p-help">Keep it exactly like Amazon listing title (trust + no confusion).</div>
      </div>

      <!-- Amazon URL -->
      <div class="col-12">
        <label class="p-label">Amazon Affiliate URL</label>
        <input name="amazon_url" type="url" class="form-control p-input"
               value="{{ old('amazon_url') }}"
               placeholder="https://www.amazon.com/..." required>
        <div class="p-help">Paste your affiliate link here (with your tag).</div>
      </div>

      <!-- Image URL -->
      <div class="col-12">
        <label class="p-label">Main Image URL (Amazon CDN)</label>
        <input name="image_url" type="url" class="form-control p-input"
               value="{{ old('image_url') }}"
               placeholder="https://m.media-amazon.com/images/..." required>
        <div class="p-help">Use <b>m.media-amazon.com</b> image URL (best). Don’t paste product page URL here.</div>
      </div>

      <div class="p-divider"></div>
      <div class="p-section-title">Short Description</div>

      <!-- Summary -->
      <div class="col-12">
        <label class="p-label">Short Summary (max 2 lines)</label>
        <textarea name="summary" class="form-control p-textarea" rows="2"
                  placeholder="A moisturizing lip balm designed to relieve dryness.">{{ old('summary') }}</textarea>
        <div class="p-help">Keep it short. Avoid medical claims. Stay simple & honest.</div>
      </div>

      <!-- Features -->
      <div class="col-12 col-md-4">
        <label class="p-label">Feature 1</label>
        <input name="feature_1" type="text" class="form-control p-input"
               value="{{ old('feature_1') }}"
               placeholder="Relieves dry lips">
      </div>

      <div class="col-12 col-md-4">
        <label class="p-label">Feature 2</label>
        <input name="feature_2" type="text" class="form-control p-input"
               value="{{ old('feature_2') }}"
               placeholder="Fragrance-free">
      </div>

      <div class="col-12 col-md-4">
        <label class="p-label">Feature 3</label>
        <input name="feature_3" type="text" class="form-control p-input"
               value="{{ old('feature_3') }}"
               placeholder="Daily lip care">
      </div>

      <div class="p-divider"></div>
      <div class="p-section-title">Display Settings</div>

      <!-- Badge -->
      <div class="col-6">
        <label class="p-label">Badge (optional)</label>
        <select name="badge" class="form-select p-select">
          <option value="" {{ old('badge')=='' ? 'selected' : '' }}>None</option>
          <option value="Popular" {{ old('badge')=='Popular' ? 'selected' : '' }}>Popular</option>
          <option value="New" {{ old('badge')=='New' ? 'selected' : '' }}>New</option>
          <option value="Trending" {{ old('badge')=='Trending' ? 'selected' : '' }}>Trending</option>
        </select>
      </div>

      <!-- Order -->
      <div class="col-6">
        <label class="p-label">Display Order (1–8)</label>
        <input name="display_order" type="number" min="1" max="8" class="form-control p-input"
               value="{{ old('display_order', 1) }}" required>
      </div>

      <!-- Save -->
      <div class="col-12 pt-2">
        <button type="submit" class="btn btn-light w-100 p-btn">
          ✅ Save Product
        </button>
        <div class="text-white-50 mt-2 text-center" style="font-size:11px;">
          After save → it will insert into DB and show in Product List.
        </div>
      </div>
    </form>
  </div>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</x-app-layout>
