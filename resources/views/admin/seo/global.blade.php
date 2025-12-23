<x-app-layout>
  <x-slot name="header">
    <div class="fw-bold">🌐 Global SEO</div>
    <div class="text-muted2" style="font-size:12px;">Homepage SEO settings</div>
  </x-slot>

  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif

  <form method="POST" action="{{ route('admin.seo.global.save') }}">
    @csrf

    <div class="row g-3">
      <div class="col-12 col-lg-6">
        <div class="card bg-transparent border-light border-opacity-10">
          <div class="card-body">
            <div class="fw-bold mb-2">Homepage Meta</div>

            <div class="mb-2">
              <label class="form-label">Meta Title</label>
              <input class="form-control" name="home_title"
                value="{{ old('home_title', $seo['home_title'] ?? 'Sarah Store — Beauty Picks & Prime') }}">
            </div>

            <div class="mb-2">
              <label class="form-label">Meta Description</label>
              <textarea class="form-control" name="home_description" rows="4">{{ old('home_description', $seo['home_description'] ?? 'Premium beauty picks and Prime benefits. We do not sell products; actions happen on Amazon.') }}</textarea>
            </div>

            <div class="mb-2">
              <label class="form-label">OG Image URL (optional)</label>
              <input class="form-control" name="home_og_image"
                value="{{ old('home_og_image', $seo['home_og_image'] ?? '') }}"
                placeholder="https://yourdomain.com/images/og.jpg">
            </div>

            <button class="btn btn-light">Save Global SEO</button>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-6">
        <div class="card bg-transparent border-light border-opacity-10">
          <div class="card-body">
            <div class="fw-bold mb-2">Indexing</div>

            <div class="mb-2">
              <label class="form-label">Canonical URL (optional)</label>
              <input class="form-control" name="home_canonical"
                value="{{ old('home_canonical', $seo['home_canonical'] ?? '') }}"
                placeholder="https://sarahmatches.com/">
            </div>

            <div class="form-check mb-2">
              <input class="form-check-input" type="checkbox" id="home_noindex" name="home_noindex" value="1"
                {{ old('home_noindex', $seo['home_noindex'] ?? '0') == '1' ? 'checked' : '' }}>
              <label class="form-check-label" for="home_noindex">Noindex (disable indexing)</label>
            </div>

            <div class="small text-muted2">Tip: Noindex শুধুই টেস্টিং অবস্থায় ON রাখবে।</div>
          </div>
        </div>
      </div>
    </div>
  </form>
</x-app-layout>
