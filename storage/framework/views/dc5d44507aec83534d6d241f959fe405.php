<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
   <?php $__env->slot('header', null, []); ?> 
    <div class="fw-bold text-white fs-4">Dashboard</div>
    <div class="text-white-50" style="font-size:13px;">
      Admin access • Metrics will be real after tracking is added
    </div>
   <?php $__env->endSlot(); ?>

  <?php
    $todayVisitors = $todayVisitors ?? 0;
    $totalVisitors = $totalVisitors ?? 0;
    $todayClicks   = $todayClicks ?? 0;
    $topCountry    = $topCountry ?? '—';
  ?>

  <div class="row g-3">

    <div class="col-12 col-md-6">
      <div class="p-4 rounded-4" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.10);">
        <div class="text-white-50" style="font-size:13px;">Today Visitors</div>
        <div class="display-6 fw-bold"><?php echo e($todayVisitors); ?></div>
      </div>
    </div>

    <div class="col-12 col-md-6">
      <div class="p-4 rounded-4" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.10);">
        <div class="text-white-50" style="font-size:13px;">Total Visitors</div>
        <div class="display-6 fw-bold"><?php echo e($totalVisitors); ?></div>
      </div>
    </div>

    <div class="col-12 col-md-6">
      <div class="p-4 rounded-4" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.10);">
        <div class="text-white-50" style="font-size:13px;">Today Amazon Clicks</div>
        <div class="display-6 fw-bold"><?php echo e($todayClicks); ?></div>
      </div>
    </div>

    <div class="col-12 col-md-6">
      <div class="p-4 rounded-4" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.10);">
        <div class="text-white-50" style="font-size:13px;">Top Country</div>
        <div class="h3 fw-bold mb-0"><?php echo e($topCountry); ?></div>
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
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH /storage/emulated/0/laravel/sarahstore/resources/views/dashboard.blade.php ENDPATH**/ ?>