<x-app-layout>
  <x-slot name="header">
    <div class="fw-bold">🧩 Product SEO</div>
    <div class="text-muted2" style="font-size:12px;">SEO template for product pages</div>
  </x-slot>

  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif

  <form method="POST" action="{{ route('admin.seo.products.save') }}">
    @csrf

    <div class="card bg-transparent border-light border-opacity-10">
      <div class="card-body">
        <div class="fw-bold mb-2">Templates</div>
        <div class="small text-muted2 mb-3">
          Available variables: <code>{PRODUCT_TITLE}</code> <code>{PRODUCT_SUMMARY}</code>
        </div>

        <div class="mb-2">
          <label class="form-label">Meta Title Template</label>
          <input class="form-control" name="product_title_tpl"
            value="{{ old('product_title_tpl', $seo['product_title_tpl'] ?? '{PRODUCT_TITLE} — Sarah Store') }}">
        </div>

        <div class="mb-2">
          <label class="form-label">Meta Description Template</label>
          <textarea class="form-control" name="product_desc_tpl" rows="4">{{ old('product_desc_tpl', $seo['product_desc_tpl'] ?? '{PRODUCT_SUMMARY} Buy on Amazon via Sarah Store.') }}</textarea>
        </div>

        <div class="mb-2">
          <label class="form-label">Default Keywords (comma separated)</label>
          <input class="form-control" name="product_keywords"
            value="{{ old('product_keywords', $seo['product_keywords'] ?? 'beauty, skincare, makeup, prime deals') }}">
        </div>

        <button class="btn btn-light">Save Product SEO</button>
      </div>
    </div>
  </form>
</x-app-layout>
