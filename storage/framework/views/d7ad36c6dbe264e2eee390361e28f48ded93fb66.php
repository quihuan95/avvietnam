<div>
    <h3><?php echo e($tag->name); ?></h3>
    <?php echo Theme::breadcrumb()->render(); ?>

</div>

<div>
    <?php if($posts->count() > 0): ?>
        <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article>
                <div>
                    <a href="<?php echo e($post->url); ?>"><img src="<?php echo e(url($post->image)); ?>" alt="<?php echo e($post->name); ?>"></a>
                </div>
                <div>
                    <header>
                        <h3><a href="<?php echo e($post->url); ?>"><?php echo e($post->name); ?></a></h3>
                        <div>
                            <a href="#"><?php echo e(date_from_database($post->created_at, 'M d, Y')); ?></a> - <span><?php echo e($post->user->getFullName()); ?></span>>
                            <?php if($post->categories->first()): ?>
                                <a href="<?php echo e($post->categories->first()->url); ?>"><?php echo e($post->categories->first()->name); ?></a>
                            <?php endif; ?>
                        </div>
                    </header>
                    <div>
                        <p><?php echo e($post->description); ?></p>
                    </div>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div>
            <?php echo $posts->links(); ?>

        </div>
    <?php else: ?>
        <div>
            <p><?php echo e(__('There is no data to display!')); ?></p>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH /www/wwwroot/avvietnam.com/platform/plugins/blog/resources/views//themes/tag.blade.php ENDPATH**/ ?>