<?php
$yellowText = explode(' ', $catalogName)[0];
?>
<div class="av-items-category">
  <h3 class="av-title"><?php echo e($catalogName); ?></h3>
  <div class="av-items-wrapper">
    <div class="av-large-img-item">
      <a href="<?php echo e($catalogParentItem->url); ?>">
        <img class="img-responsive av-thumbnail grayscale lazy"
          data-src="<?php echo e(get_object_image($featuredImage, 'featured')); ?>"
          src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='200'%3E%3Crect width='100%25' height='100%25' fill='%23f0f0f0'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='%23999'%3ELoading...%3C/text%3E%3C/svg%3E">
        <span class="title">
          <span class="yellow"><?php echo e($yellowText); ?></span>
          <?php echo e(explode(' ', $catalogName)[1]); ?>

        </span>
      </a>
    </div>
    <!--.av-large-img-item-->

    <?php if(!empty($relatedIds)): ?>

    <div class="av-list-thumbnail-items">
      <div class="av-list-by-category owl-carousel" data-items="4" data-margin="15">

        <?php $__currentLoopData = $relatedIds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relatedId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
        $prosoundChildren = get_category_by_id($relatedId);
        ?>

        <?php
        $featuredChildrenImage = get_field($prosoundChildren, 'image');
        ?>
        <div class="av-thumbnail-item">
          <div class="av-border">
            <a class="av-link" href="<?php echo e($prosoundChildren->url); ?>">
              <img class="lazy" data-src="<?php echo e(get_object_image($featuredChildrenImage, 'featured')); ?>"
                src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='150'%3E%3Crect width='100%25' height='100%25' fill='%23f0f0f0'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='%23999'%3ELoading...%3C/text%3E%3C/svg%3E">
            </a>
            <a class="title"> <?php echo e($prosoundChildren->name); ?> </a>
          </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

      </div>

    </div>
    <!--.av-list-thumbnail-items-->

    <?php else: ?>
    <?php
    $equipments = get_posts_by_category($catalogId, 30);
    ?>
    <?php if($equipments->count() > 0): ?>

    <div class="av-list-thumbnail-items">
      <div class="av-list-by-category owl-carousel" data-items="4" data-margin="15">

        <?php $__currentLoopData = $equipments->sortBy('created_at'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $equipment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <div class="av-thumbnail-item">
          <div class="av-border">
            <a class="av-link" href="<?php echo e($equipment->url); ?>">
              <img class="lazy" data-src="<?php echo e(get_object_image($equipment->image, 'featured')); ?>"
                src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='150'%3E%3Crect width='100%25' height='100%25' fill='%23f0f0f0'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='%23999'%3ELoading...%3C/text%3E%3C/svg%3E">
            </a>
            <a class="title"> <?php echo e($equipment->name); ?> </a>
          </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

      </div>

    </div>
    <!--.av-list-thumbnail-items-->


    <?php endif; ?>

    <?php endif; ?>
  </div>
  <!--.av-items-wrapper-->
</div>
<!--.av-items-category--><?php /**PATH /www/wwwroot/avvietnam.com/platform/themes/avstudio/partials/shortcodes/products-by-cat-id.blade.php ENDPATH**/ ?>