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
    <div class="fw-bold">🧩 Product SEO</div>
    <div class="text-muted2" style="font-size:12px;">SEO template for product pages</div>
   <?php $__env->endSlot(); ?>

  <?php if(session('ok')): ?>
    <div class="alert alert-success"><?php echo e(session('ok')); ?></div>
  <?php endif; ?>

  <form method="POST" action="<?php echo e(route('admin.seo.products.save')); ?>">
    <?php echo csrf_field(); ?>

    <div class="card bg-transparent border-light border-opacity-10">
      <div class="card-body">
        <div class="fw-bold mb-2">Templates</div>
        <div class="small text-muted2 mb-3">
          Available variables: <code>{PRODUCT_TITLE}</code> <code>{PRODUCT_SUMMARY}</code>
        </div>

        <div class="mb-2">
          <label class="form-label">Meta Title Template</label>
          <input class="form-control" name="product_title_tpl"
            value="<?php echo e(old('product_title_tpl', $seo['product_title_tpl'] ?? '{PRODUCT_TITLE} — Sarah Store')); ?>">
        </div>

        <div class="mb-2">
          <label class="form-label">Meta Description Template</label>
          <textarea class="form-control" name="product_desc_tpl" rows="4"><?php echo e(old('product_desc_tpl', $seo['product_desc_tpl'] ?? '{PRODUCT_SUMMARY} Buy on Amazon via Sarah Store.')); ?></textarea>
        </div>

        <div class="mb-2">
          <label class="form-label">Default Keywords (comma separated)</label>
          <input class="form-control" name="product_keywords"
            value="<?php echo e(old('product_keywords', $seo['product_keywords'] ?? 'beauty, skincare, makeup, prime deals')); ?>">
        </div>

        <button class="btn btn-light">Save Product SEO</button>
      </div>
    </div>
  </form>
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
<?php /**PATH /storage/emulated/0/laravel/sarahstore/resources/views/admin/seo/products.blade.php ENDPATH**/ ?>