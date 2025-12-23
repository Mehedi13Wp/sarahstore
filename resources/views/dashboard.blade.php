<x-app-layout>
  <x-slot name="header">
    <div class="fw-bold text-white fs-4">Dashboard</div>
    <div class="text-white-50" style="font-size:13px;">
      Admin access • Metrics will be real after tracking is added
    </div>
  </x-slot>

  @php
    $todayVisitors = $todayVisitors ?? 0;
    $totalVisitors = $totalVisitors ?? 0;
    $todayClicks   = $todayClicks ?? 0;
    $topCountry    = $topCountry ?? '—';
  @endphp

  <div class="row g-3">

    <div class="col-12 col-md-6">
      <div class="p-4 rounded-4" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.10);">
        <div class="text-white-50" style="font-size:13px;">Today Visitors</div>
        <div class="display-6 fw-bold">{{ $todayVisitors }}</div>
      </div>
    </div>

    <div class="col-12 col-md-6">
      <div class="p-4 rounded-4" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.10);">
        <div class="text-white-50" style="font-size:13px;">Total Visitors</div>
        <div class="display-6 fw-bold">{{ $totalVisitors }}</div>
      </div>
    </div>

    <div class="col-12 col-md-6">
      <div class="p-4 rounded-4" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.10);">
        <div class="text-white-50" style="font-size:13px;">Today Amazon Clicks</div>
        <div class="display-6 fw-bold">{{ $todayClicks }}</div>
      </div>
    </div>

    <div class="col-12 col-md-6">
      <div class="p-4 rounded-4" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.10);">
        <div class="text-white-50" style="font-size:13px;">Top Country</div>
        <div class="h3 fw-bold mb-0">{{ $topCountry }}</div>
      </div>
    </div>

    <div class="col-12">
      <div class="p-4 rounded-4" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.10);">
        <div class="fw-bold mb-1">Next Steps</div>
        <div class="text-white-50" style="font-size:13px;">
          1) Product List + Edit/Delete ✅<br>
          2) Click Tracking (Amazon button click) ✅<br>
          3) Visitor Tracking (IP + Country) ✅
        </div>
      </div>
    </div>

  </div>
</x-app-layout>
