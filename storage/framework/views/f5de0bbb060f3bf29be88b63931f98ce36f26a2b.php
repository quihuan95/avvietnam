<?php if($posts->count() > 0): ?>
		 
    <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <article class="post post__horizontal mb-40 clearfix item-box col-md-4">
           	<div class="post__thumbnail">
	           	<a href="/<?php echo e($post->url); ?>" class="post__overlay">
	            <?php if($post->image): ?>
                <img class="img-responsive" src="<?php echo e(get_object_image($post->image, 'medium')); ?>" alt="<?php echo e($post->name); ?>">
                <?php endif; ?>
                </a>
            </div>
            
            <div class="post__content-wrap">
                <header class="post__header">
                    <h3 class="post__title"><a href="<?php echo e($post->url); ?>"><?php echo e($post->name); ?></a></h3>
                    <div class="post__meta"><span class="post__created-at"><i class="ion-clock"></i><a href="#"><?php echo e(date_from_database($post->created_at, 'M d, Y')); ?></a></span>
                       
                       
                </header>
                <div class="post__content">
                    <p data-number-line="4"><?php echo e($post->description); ?></p>
                </div>
            </div>
            	
           
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    
<?php endif; ?><?php /**PATH /www/wwwroot/avvietnam.com/platform/themes/avstudio/partials/infinity-post.blade.php ENDPATH**/ ?>