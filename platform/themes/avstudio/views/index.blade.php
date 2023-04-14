@php
use Botble\Blog\Repositories\Interfaces\CategoryInterface;
\SeoHelper::openGraph()->setImage('http://avvietnam.com/public/img/logo-av.png');
\SeoHelper::openGraph()->setTitle(theme_option('seo_title'));
\SeoHelper::openGraph()->setDescription(theme_option('seo_description'));
\SeoHelper::openGraph()->setUrl('/');
\SeoHelper::openGraph()->setType('home');


$meta = new \Botble\SeoHelper\SeoTwitter;
$meta->setTitle(theme_option('seo_title'));
$meta->addImage('http://avvietnam.com/public/img/logo-av.png');
$meta->setDescription(theme_option('seo_description'));
\SeoHelper::setSeoTwitter($meta);

@endphp
<style>
/*	#bg-text-banner-slider{

	}*/
</style>
<div class="container-fluid">
		<div class="row">
			<div id="slider-wrapper">

			{!! do_shortcode('[simple-slider key="home-slide"]') !!}

			<div id="bg-text-banner-slider" class="animate__animated animate__fadeInLeftBig">
				<div class="title">AV VIETNAM</div>
				<div class="description">
					<p>The leading professional<br/> <span class="strong">AV</span> <span class="underline">company in</span> <span class="strong">Vietnam</span></p>
				</div>
			</div>

			</div>


		</div><!-- .row -->

</div><!-- .container -->

	  	<section id="main">
		  	<section id="av-service" class="section-01 mt30">
		<div class="av-container">

					<div class="wrapper">
    <h1 class="av-title">AV Service</h1>
    <div class="av-description">
    	 <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ __("av_home_section_1") }} </p>
    </div>

    {!! do_shortcode('[products-by-cat-id catalogId="19" catalogName="Pro Sound"][/products-by-cat-id]') !!}

    {!! do_shortcode('[products-by-cat-id catalogId="20" catalogName="Pro Light"][/products-by-cat-id]') !!}

    {!! do_shortcode('[products-by-cat-id catalogId="21" catalogName="Video Display"][/products-by-cat-id]') !!}

    {!! do_shortcode('[products-by-cat-id catalogId="22" catalogName="Conf. Equip"][/products-by-cat-id]') !!}

    {!! do_shortcode('[products-by-cat-id catalogId="23" catalogName="Event Staff"][/products-by-cat-id]') !!}

    {!! do_shortcode('[products-by-cat-id catalogId="24" catalogName="Stage Effect"][/products-by-cat-id]') !!}
    {{-- <div class="av-items">
    	<div class="row">
    		<div class="col-md-4">
    			<div class="av-item">
	    			<a href="/pro-sound">
	    			<img class="img-responsive av-thumbnail grayscale" src="/public/img/category/cat01.png">
	    			<span class="title">
    				<span class="yellow">Pro</span>
    				sound
	    			</span>
	    			</a>
    			</div>
    		</div>
    		<div class="col-md-4">
    			<div class="av-item">
	    			<a href="/pro-light">
		    			<img class="img-responsive av-thumbnail grayscale" src="/public/img/category/cat02.png">
	    			<span class="title">
    				<span class="yellow">Pro</span>
    				light
	    			</span>
	    			</a>
    			</div>
    		</div>
    		<div class="col-md-4">
    			<div class="av-item">
	    			<a href="/video-display">
		    			<img class="img-responsive av-thumbnail grayscale" src="/public/img/category/cat03.png">
	    			<span class="title">
    				<span class="yellow">Video</span>
    				Display
	    			</span>
	    			</a>
    			</div>
    		</div>
    	</div><!-- .row -->
    	<div class="row av-light-type-2">
    		<div class="col-md-4">
    			<div class="av-item">
	    			<a href="/conf-equip">
		    			<img class="img-responsive av-thumbnail grayscale" src="/public/img/category/cat04.png">
	    			<span class="title">
    				<span class="yellow">Conf.</span>
    				Equip
	    			</span>
	    			</a>
    			</div>
    		</div>
    		<div class="col-md-4">
    			<div class="av-item">
	    			<a href="/event-staffing">
		    			<img class="img-responsive av-thumbnail grayscale" src="/public/img/category/cat05.png">
	    			<span class="title">
    				<span class="yellow">Event</span>
    				Staffing
	    			</span>
	    			</a>
    			</div>
    		</div>
    		<div class="col-md-4">
    			<div class="av-item">
	    			<a href="/stage-effects">
	    			<img class="img-responsive av-thumbnail grayscale" src="/public/img/category/cat06.png">
	    			<span class="title">
    				<span class="yellow">Stage</span>
    				Effects
	    			</span>
	    			</a>
    			</div>
    		</div>
    	</div><!-- .row -->
    </div> --}}

  </div>

		</div>
		  	</section>
		  	<section id="av-our-clients" class="mt30">
			  	<div class="av-container">
			  		<h1 class="av-title">{{ __('Our Clients') }}</h1>
			  	<div id="our-clients-slider" class="owl-carousel carousel">
			  		<div class="item">

				  				<div class="information-our-clients">
					  		<div class="row">
					  			<div class="col-md-4">
					  				<div class="av-logo-client">
				  				<img src="/public/img/img-viettel-clients.png">
					  				</div>
					  			</div>
					  			<div class="col-md-8">
					  				<div class="av-comment-client">
						  				<strong>"AV Vietnam is really professional."</strong>

						  				We fully trust in entrusting them with our 25th anniversary program. We are very happy about that. They are very enthusiasic, dynamic and extremely professional. Next time, we will still choose them to work together<br/>
						  				<span class="thanks">Thank you very much!</span>

					  				</div>
					  			</div>
					  		</div><!-- .row -->


				  		</div>


				  	</div>
			  		<div class="item"><h4>2</h4></div>
			  		<div class="item"><h4>3</h4></div>
			  		<div class="item"><h4>4</h4></div>
			  		<div class="item"><h4>5</h4></div>

				</div>

			  	<ul id='our-clients-slider-dots' class='owl-dots'>
				  	<li class='owl-dot active'><!-- Anything in here --></li>
				  	<li class='owl-dot'></li>
				  	<li class='owl-dot'></li>
				  	<li class='owl-dot'></li>
				  	<li class='owl-dot'></li>
  				</ul>
			  	</div><!-- .container -->


		  	</section>
		  	<section id="av-our-clients-horizontal" class="section-03">
			  	<div class="av-container">
			  		<div class="row">
			  			<div id="our-clients-horizontal-slider" class="owl-carousel owl-theme carousel">
			  		<div class="item">
				  		<img src="public/img/logo-ey.png" class="grayscale" alt="logo-ey">
				  	</div>
			  		<div class="item">
			  		<img src="public/img/logo-coty.png" class="grayscale" alt="logo-coty" >
			  		</div>
			  		<div class="item">
			  		<img src="public/img/logo-viettel.png" class="grayscale" alt="logo-viettel">
			  		</div>
			  		<div class="item">
			  		<img src="public/img/logo-viags.png" class="grayscale" alt="logo-viags">
			  		</div>
			  		<div class="item"><img src="public/img/logo-phuonglinh.png" class="grayscale" alt="logo-phuonglinh"></div>

				</div>
			  		</div><!-- .row -->
			  	</div><!-- .container -->

		  	</section>
		  	{!! do_shortcode('[contact-form][/contact-form]') !!}

		</section><!-- #main -->

        <script>
            // window.addEventListener('DomContentLoadded', function() {
            //     $('#av-list-by-category').owlCarousel({
            //         autoPlay: false,
            //         items: 4,
            //         slideSpeed: 3000,
            //         paginationSpeed: 400,
            //         singleItem: false,
            //         dots: true
            //     });
            // })
        </script>
