<?php if(is_plugin_active('blog')): ?>
   <div class="widget_archive"><h3><?php echo e($config['name']); ?></h3>		
		<?php if(!empty(get_recent_posts($config['number_display']))): ?>
		<ul>
		<?php $__currentLoopData = get_recent_posts($config['number_display'], 85); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<li><a href="<?php echo e($post->url); ?>"> <?php echo e($post->name); ?></a></li>
		<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
		</ul>
		<?php endif; ?>
	</div>	
    
    
<?php endif; ?>
<?php /**PATH /www/wwwroot/avvietnam.com/platform/themes/avstudio/////widgets/recent-posts/templates/frontend.blade.php ENDPATH**/ ?>