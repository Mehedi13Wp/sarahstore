<x-app-layout>
  <x-slot name="header">
    <div class="fw-bold text-white fs-4">Edit Product</div>
    <div class="text-white-50" style="font-size:13px;">
      Update product details safely (Amazon-safe fields)
    </div>
  </x-slot>

  @if(session('success'))
    <div class="alert alert-success mb-3">{{ session('success') }}</div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger mb-3">
      <div class="fw-semibold mb-1">Please fix these:</div>
      <ul class="mb-0">
        @foreach($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div style="
    padding:24px;border-radius:22px;
    background:
      radial-gradient(900px 400px at 10% 0%, rgba(236,72,153,.22), transparent 60%),
      radial-gradient(900px 400px at 90% 10%, rgba(99,102,241,.22), transparent 60%),
      linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.03));
    border:1px solid rgba(255,255,255,.12);
    backdrop-filter: blur(18px);
    box-shadow:0 25px 55px rgba(0,0,0,.35);
  ">

    <form method="POST" action="{{ route('admin.products.update', $product->id) }}" class="row g-3">
      @csrf
      @method('PUT')

      <div class="col-12">
        <label class="form-label text-white-50">Product Title (Exact Amazon)</label>
        <input name="title" type="text" class="form-control"
               value="{{ old('title', $product->title) }}"
               placeholder="Aquaphor Lip Repair Stick" required>
      </div>

      <div class="col-12">
        <label class="form-label text-white-50">Amazon Affiliate URL</label>
        <input name="amazon_url" type="url" class="form-control"
               value="{{ old('amazon_url', $product->amazon_url) }}"
               placeholder="https://www.amazon.com/your-affiliate-link" required>
      </div>

      <div class="col-12">
        <label class="form-label text-white-50">Main Image URL (Amazon CDN)</label>
        <input name="image_url" type="url" class="form-control"
               value="{{ old('image_url', $product->image_url) }}"
               placeholder="https://m.media-amazon.com/images/..." required>
        <div class="text-white-50 mt-2" style="font-size:12px;">
          Preview:
        </div>
        <div class="mt-2">
          <img src="{{ old('image_url', $product->image_url) }}"
               onerror="this.style.display='none'; document.getElementById('noimg').style.display='block';"
               style="width:96px;height:96px;object-fit:cover;border-radius:16px;border:1px solid rgba(255,255,255,.18);">
          <div id="noimg" style="display:none" class="text-warning small mt-2">
            Image URL invalid / blocked. Use direct m.media-amazon.com image URL.
          </div>
        </div>
      </div>

      <div class="col-12">
        <label class="form-label text-white-50">Short Summary (max 2 lines)</label>
        <textarea name="summary" class="form-control" rows="2"
          placeholder="Short 1-2 lines...">{{ old('summary', $product->summary) }}</textarea>
      </div>

      <div class="col-12 col-md-4">
        <label class="form-label text-white-50">Feature 1</label>
        <input name="feature_1" type="text" class="form-control"
               value="{{ old('feature_1', $product->feature_1) }}"
               placeholder="Relieves dry lips">
      </div>

      <div class="col-12 col-md-4">
        <label class="form-label text-white-50">Feature 2</label>
        <input name="feature_2" type="text" class="form-control"
               value="{{ old('feature_2', $product->feature_2) }}"
               placeholder="Fragrance-free formula">
      </div>

      <div class="col-12 col-md-4">
        <label class="form-label text-white-50">Feature 3</label>
        <input name="feature_3" type="text" class="form-control"
               value="{{ old('feature_3', $product->feature_3) }}"
               placeholder="Daily lip care use">
      </div>

      <div class="col-6">
        <label class="form-label text-white-50">Badge (optional)</label>
        <select name="badge" class="form-select">
          <option value="" {{ old('badge', $product->badge)=='' ? 'selected' : '' }}>None</option>
          <option value="Popular" {{ old('badge', $product->badge)=='Popular' ? 'selected' : '' }}>Popular</option>
          <option value="New" {{ old('badge', $product->badge)=='New' ? 'selected' : '' }}>New</option>
          <option value="Trending" {{ old('badge', $product->badge)=='Trending' ? 'selected' : '' }}>Trending</option>
        </select>
      </div>

      <div class="col-6">
        <label class="form-label text-white-50">Display Order (1–8)</label>
        <input name="display_order" type="number" min="1" max="8"
               class="form-control"
               value="{{ old('display_order', $product->display_order ?? 1) }}" required>
      </div>

      <div class="col-12 d-grid gap-2">
        <button type="submit" class="btn btn-primary fw-semibold">
          ✅ Update Product
        </button>

        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-light">
          ← Back to Product List
        </a>
      </div>
    </form>
  </div>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</x-app-layout>
