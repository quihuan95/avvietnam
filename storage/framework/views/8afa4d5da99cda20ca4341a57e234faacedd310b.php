<?php $__env->startSection('content'); ?>

    <div style="margin: 50px;">
        <div class="col-md-10">
            <h3><?php echo e(trans('core/base::errors.404_title')); ?></h3>
            <p><?php echo e(trans('core/base::errors.reasons')); ?></p>
            <ul>
                <?php echo clean(trans('core/base::errors.404_msg')); ?>

            </ul>

            <p><?php echo clean(trans('core/base::errors.try_again')); ?></p>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('core/base::errors.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /www/wwwroot/avvietnam.com/platform/core/base/resources/views//errors/404.blade.php ENDPATH**/ ?>