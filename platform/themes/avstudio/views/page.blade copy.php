
<div class="container-fluid mt30">
		<div class="row">
			<div id="slider-wrapper">
			
			{!! do_shortcode('[simple-slider key="about-us-slider"][/simple-slider]') !!}
			
			<div id="bg-text-banner-slider">
				<div class="title">AV VIETNAM</div>
				<div class="description">
					<p>
						
						The leading professional<br/> <span class="strong">AV</span> <span class="underline">company in</span> <span class="strong">Vietnam</span></p>
				</div>
			</div>
				
			</div>
			
		</div><!-- .row -->
		
		</div><!-- .container -->
@if($page->slugable->key != 'services')
<style>
	.breadcrumb{
		background: transparent;
	}
</style>
<div class="container mt60">
<div class="row">
	<div class="col-md-10 col-md-offset-1">
		 <h3 class="page-intro__title">{{ $page->name }}</h3>
    {!! Theme::breadcrumb()->render() !!}
	</div>
</div><!-- .row -->
   
</div>
@endif



<div class="container mt30">
<div class="row mt30">
		<div class="col-md-10 col-md-offset-1">
		
    {!! apply_filters(PAGE_FILTER_FRONT_PAGE_CONTENT, $page->content, $page) !!}
		</div>
</div>
<p>&nbsp;</p>
</div>
