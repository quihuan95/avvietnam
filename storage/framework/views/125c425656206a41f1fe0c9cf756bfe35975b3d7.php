<style>
	#page #banner{
		height: 500px;
	}
</style>
<div id="page" class="container-fluid">
		<div class="row">
			<div id="slider-wrapper">

			<?php echo do_shortcode('[simple-slider key="about-us-slider"][/simple-slider]'); ?>


			</div>

		</div><!-- .row -->

		</div><!-- .container -->
<?php if($page->slugable->key != 'services'): ?>
<style>
	.breadcrumb{
		background: transparent;
	}
</style>
<div class="av-container mt30">
		 <h3 class="page-intro__title"><?php echo e($page->name); ?></h3>
    <?php echo Theme::breadcrumb()->render(); ?>



</div>
<?php endif; ?>



<div class="av-container">


    <?php echo apply_filters(PAGE_FILTER_FRONT_PAGE_CONTENT, $page->content, $page); ?>


<p>&nbsp;</p>
</div>
<?php /**PATH /www/wwwroot/avvietnam.com/platform/themes/avstudio/views/page.blade.php ENDPATH**/ ?>