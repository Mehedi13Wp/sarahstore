<x-app-layout>
  <x-slot name="header">
    <div class="fw-bold text-white fs-4">Product List</div>
    <div class="text-white-50" style="font-size:13px;">
      All products from database (products table)
    </div>
  </x-slot>

  @if(session('success'))
    <div class="alert alert-success mb-3">
      {{ session('success') }}
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger mb-3">
      {{ session('error') }}
    </div>
  @endif

  <div class="d-flex justify-content-between align-items-center mb-3">
    <div class="text-white-50">
      Total: {{ $products->count() }}
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-light btn-sm fw-semibold">
      ➕ Add Product
    </a>
  </div>

  @forelse($products as $p)
    <div class="mb-4 p-3"
         style="
           border-radius:20px;
           background: linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.03));
           border:1px solid rgba(255,255,255,.12);
           box-shadow:0 18px 40px rgba(0,0,0,.35);
         ">

      <!-- Image + Title -->
      <div class="d-flex gap-3 align-items-start mb-2">
        <div style="
          width:72px;height:72px;
          border-radius:14px;
          background:#1f2937;
          display:flex;align-items:center;justify-content:center;
          overflow:hidden;
          flex:0 0 auto;
        ">
          @if(!empty($p->image_url))
            <img src="{{ $p->image_url }}"
                 alt=""
                 loading="lazy"
                 referrerpolicy="no-referrer"
                 style="width:100%;height:100%;object-fit:cover;display:block;">
          @else
            <span class="text-white-50" style="font-size:12px;">No Image</span>
          @endif
        </div>

        <div style="flex:1;min-width:0;">
          <div class="fw-semibold text-white"
               style="line-height:1.3;word-break:break-word;overflow-wrap:anywhere;">
            {{ $p->title }}
          </div>
          <div class="text-white-50" style="font-size:12px;">
            Order: {{ $p->display_order }}
          </div>
        </div>
      </div>

      <!-- Summary -->
      @if(!empty($p->summary))
        <div class="text-white-50 mb-2" style="font-size:13px;word-break:break-word;overflow-wrap:anywhere;">
          {{ $p->summary }}
        </div>
      @endif

      <!-- Features -->
      <div class="d-flex flex-wrap gap-2 mb-3">
        @foreach([$p->feature_1, $p->feature_2, $p->feature_3] as $f)
          @if(!empty($f))
            <span style="
              padding:4px 10px;
              border-radius:999px;
              background:rgba(255,255,255,.08);
              color:#e5e7eb;
              font-size:12px;
            ">{{ $f }}</span>
          @endif
        @endforeach
      </div>

      <!-- ACTION BUTTONS -->
      <div class="mt-3">

        <!-- Top row: Edit | Delete (2 buttons in one line on mobile) -->
        <div class="d-flex gap-2 mb-2">
          <a href="{{ route('admin.products.edit', $p->id) }}"
             class="btn btn-outline-light btn-sm flex-fill"
             style="white-space:nowrap;">
            ✏️ Edit
          </a>

          <form method="POST"
                action="{{ route('admin.products.destroy', $p->id) }}"
                class="flex-fill m-0"
                onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="btn btn-outline-danger btn-sm w-100"
                    style="white-space:nowrap;">
              🗑 Delete
            </button>
          </form>
        </div>

        <!-- Bottom row: Amazon -->
        <a href="{{ $p->amazon_url }}"
           target="_blank"
           rel="nofollow noopener"
           class="btn btn-light btn-sm w-100 fw-semibold">
          🔗 Open on Amazon
        </a>

      </div>

    </div>
  @empty
    <div class="text-white-50 text-center p-4">
      No products found.
    </div>
  @endforelse
</x-app-layout>