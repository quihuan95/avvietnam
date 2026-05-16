<style>
	#page #banner{
		height: 500px;
	}
</style>
<div id="page" class="container-fluid">
		<div class="row">
			<div id="slider-wrapper">

			{!! do_shortcode('[simple-slider key="about-us-slider"][/simple-slider]') !!}

			</div>

		</div><!-- .row -->

		</div><!-- .container -->
@if($page->slugable->key != 'services')
<style>
	.breadcrumb{
		background: transparent;
	}
</style>
<div class="av-container mt30">
		 <h3 class="page-intro__title">{{ $page->name }}</h3>
    {!! Theme::breadcrumb()->render() !!}


</div>
@endif



<div class="av-container">


    {!! apply_filters(PAGE_FILTER_FRONT_PAGE_CONTENT, $page->content, $page) !!}

<p>&nbsp;</p>
</div>
