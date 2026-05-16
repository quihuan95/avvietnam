@php
use Botble\Blog\Repositories\Interfaces\CategoryInterface;
\SeoHelper::openGraph()->setImage('https://avvietnam.com/img/logo-av.png');
\SeoHelper::openGraph()->setTitle(theme_option('seo_title'));
\SeoHelper::openGraph()->setDescription(theme_option('seo_description'));
\SeoHelper::openGraph()->setUrl('/');
\SeoHelper::openGraph()->setType('home');


$meta = new \Botble\SeoHelper\SeoTwitter;
$meta->setTitle(theme_option('seo_title'));
$meta->addImage('https://avvietnam.com/img/logo-av.png');
$meta->setDescription(theme_option('seo_description'));
\SeoHelper::setSeoTwitter($meta);



@endphp
<style>
	#bg-text-banner-slider {
		height: 215px !important;
	}

	img.lazy {
		opacity: 0;
		transition: opacity 0.3s;
	}

	img.loaded {
		opacity: 1;
	}

	@media only screen and (max-width: 768px) {
		#banner {
			height: auto;
		}

		#banner img {
			height: auto;
		}
	}
</style>
<div class="container-fluid">
	<div class="row">
		<div id="slider-wrapper">

			@if(request()->header('User-Agent') && preg_match('/Mobile|Android|iPhone|iPad/',
			request()->header('User-Agent')))
			{!! do_shortcode('[simple-slider key="home-mobile"]') !!}
			@else
			{!! do_shortcode('[simple-slider key="home-slide"]') !!}
			@endif

			<h1 id="bg-text-banner-slider" class="animate__animated animate__fadeInLeftBig">
				<span class="title">AV VIETNAM</span>
				<span class="description">
					The leading professional<br /> <span class="strong">AV</span> <span class="underline">company
						in</span> <span class="strong">Vietnam</span></br>
					<span class="strong">
						GLOBAL CONNECTION
					</span>
				</span>
			</h1>

		</div>


	</div><!-- .row -->

</div><!-- .container -->

<section id="main">
	<section id="av-service" class="section-01 mt30">
		<div class="av-container">

			<div class="wrapper">
				<h2 class="av-title">AV Service</h2>
				<div class="av-description">
					<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ __("av_home_section_1") }} </p>
				</div>

				{!! do_shortcode('[products-by-cat-id catalogId="19" catalogName="Pro Sound"][/products-by-cat-id]') !!}

				{!! do_shortcode('[products-by-cat-id catalogId="20" catalogName="Pro Light"][/products-by-cat-id]') !!}

				{!! do_shortcode('[products-by-cat-id catalogId="21" catalogName="Video Display"][/products-by-cat-id]')
				!!}

				{!! do_shortcode('[products-by-cat-id catalogId="22" catalogName="Conf. Equip"][/products-by-cat-id]')
				!!}

				{!! do_shortcode('[products-by-cat-id catalogId="23" catalogName="Event Staff"][/products-by-cat-id]')
				!!}

				{!! do_shortcode('[products-by-cat-id catalogId="24" catalogName="Stage Effect"][/products-by-cat-id]')
				!!}
				{{-- <div class="av-items">
					<div class="row">
						<div class="col-md-4">
							<div class="av-item">
								<a href="/pro-sound">
									<img class="img-responsive av-thumbnail grayscale"
										src="/public/img/category/cat01.png">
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
									<img class="img-responsive av-thumbnail grayscale"
										src="/public/img/category/cat02.png">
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
									<img class="img-responsive av-thumbnail grayscale"
										src="/public/img/category/cat03.png">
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
									<img class="img-responsive av-thumbnail grayscale"
										src="/public/img/category/cat04.png">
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
									<img class="img-responsive av-thumbnail grayscale"
										src="/public/img/category/cat05.png">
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
									<img class="img-responsive av-thumbnail grayscale"
										src="/public/img/category/cat06.png">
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
			<h2 class="av-title">{{ __('Our Clients') }}</h2>
			<div id="our-clients-slider" class="owl-carousel carousel">
				<div class="item">

					<div class="information-our-clients">
						<div class="row">
							<div class="col-md-4">
								<div class="av-logo-client">
									<img src="/img/Ảnh 1.VCCI.jpg">
								</div>
							</div>
							<div class="col-md-8">
								<div class="av-comment-client">
									<strong>"Supporting women-owned businesses to participate in the supply chain
										through sustainable development tools"</strong>

									BETTER THAN AWESOME! <br />

									Even though the work is not your responsibility, HBG staff still do it
									enthusiastically without worrying about anything. That's what makes us most
									grateful. Thank you to all of you who participated in making this event
									possible.<br />

								</div>
							</div>
						</div><!-- .row -->


					</div>


				</div>
				<div class="item">
					<div class="information-our-clients">
						<div class="row">
							<div class="col-md-4">
								<div class="av-logo-client">
									<img src="/img/Ảnh 2. tamagawa.png">
								</div>
							</div>
							<div class="col-md-8">
								<div class="av-comment-client">
									<strong>"Groundbreaking ceremony for the new factory project of Tamagawa Vietnam
										Co., Ltd"</strong>

									Regarding human resources, you know how to proactively arrange personnel and be
									resourceful during the event, which we rate well. The equipment makers have a
									professional, agile demeanor and enthusiastic customer support. In the next event,
									we still want to use HBG's services<br />

								</div>
							</div>
						</div><!-- .row -->


					</div>
				</div>
				<div class="item">
					<div class="information-our-clients">
						<div class="row">
							<div class="col-md-4">
								<div class="av-logo-client">
									<img src="/img/Ảnh 3. IFC.png">
								</div>
							</div>
							<div class="col-md-8">
								<div class="av-comment-client">
									<strong>"Business Forum on Reducing Losses in Agricultural and Food Systems in
										Vietnam - IFC"</strong>

									Overall, the service is very good, and we are very satisfied. The staff and
									designers support us very enthusiastically. We are most impressed with your care
									staff for their close attention, continuous support and always being in the
									room.<br />

								</div>
							</div>
						</div><!-- .row -->


					</div>
				</div>

			</div>

			<ul id='our-clients-slider-dots' class='owl-dots'>
				<li class='owl-dot active'>
					<!-- Anything in here -->
				</li>
				<li class='owl-dot'></li>
				<li class='owl-dot'></li>
			</ul>
		</div><!-- .container -->


	</section>
	{!! Theme::partial('clients') !!}

	{{-- {!! do_shortcode('[contact-form][/contact-form]') !!} --}}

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


<script>
	// Lazy loading implementation
document.addEventListener('DOMContentLoaded', function() {
    const lazyImages = document.querySelectorAll('img.lazy');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                img.classList.add('loaded');
                observer.unobserve(img);
            }
        });
    }, {
        rootMargin: '50px 0px',
        threshold: 0.01
    });

    lazyImages.forEach(img => {
        imageObserver.observe(img);
    });
});
</script>