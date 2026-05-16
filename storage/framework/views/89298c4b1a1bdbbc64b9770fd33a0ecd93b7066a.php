<?php if(count($sliders) > 0): ?>

<div id="banner" class="owl-carousel owl-theme carousel" data-single="true" data-auto-play="true">
    <?php $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="item">
        <a href="<?php echo e($slider->link); ?>"><img rel="preload" as="image" fetchpriority="high"
                src="<?php echo e(get_object_image($slider->image)); ?>" alt="<?php echo e($slider->title); ?>"></a>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</div>

<?php endif; ?><?php /**PATH /www/wwwroot/avvietnam.com/platform/plugins/simple-slider/resources/views//sliders.blade.php ENDPATH**/ ?>