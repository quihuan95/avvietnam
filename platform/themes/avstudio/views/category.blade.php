@php
use Botble\Blog\Repositories\Interfaces\PostInterface;

@endphp
<link rel="stylesheet" href="/fancybox/jquery.fancybox.css?v=2.1.7" type="text/css" media="screen" />
 <script type="text/javascript" src="/fancybox/jquery.fancybox.pack.js"></script>
 <script type="text/javascript" src="/fancybox/jquery.mousewheel-3.0.4.pack.js"></script>
<style>
	.av-category h1.av-title:nth-word(0){
		color: #000 !important;
	}

    .av-category .h1.av-title{
        font-family: "Gilroy";
        text-align: left;
        font-size: 2.3em;
        color: #fff;
        text-transform: uppercase;
        position: relative;
    }

    .av-category .h1.av-title:after {
        content: "";
        background: url(../img/audio/bg-title.png) no-repeat top left;
        width: 560px;
        height: 50px;
        background-size: contain;
        position: absolute;
        float: right;
        top: 16px;
    }

    .av-category .h1.av-title .first-word {
        color: #efc40d !important;
    }
	#av-detail-info{
		margin-top: 100px;
	}

	#av-detail-info .row{
		height: 18vw;
	}

	#av-detail{
		height: auto !important;
	}

	.av-category{
		position: relative;
	}

	.modal-dialog{
		height: 400px !important;

	}

	.modal-dialog .modal-body{
		height: 400px !important;
		overflow: scroll;
	}

	.modal-title{
		font-family: "UTM Avo Bold";
		float: left;
		font-size: 1.6em;
		color: #000;
	}
	.modal-body p{
		font-family: "UTM Avo";
		color: #000;
		text-align: justify;
	}
	.fa-star{
		color: #000;
	}
	.star-rate{
		position: relative;
		top: 10px;
		left: 20px;
	}
	.checked {
	color: red;
	}

	.close{
		font-size: 2em;
	}

	.modal-body ul li a{
		font-family: "UTM Avo";
		color: #000;
		line-height: 1.9em;
		font-size: 1.2em;
	}

	.modal-body ul li a:hover{
		text-decoration: none;
	}

	.modal.in .modal-dialog
{
    -webkit-transform: translate(0, calc(50vh - 50%));
    -ms-transform: translate(0, 50vh) translate(0, -50%);
    -o-transform: translate(0, calc(50vh - 50%));
    transform: translate(0, 50vh) translate(0, -50%);
}

.modal-content p{

	font-weight:  normal !important;
}

.modal-content p, .modal-content span, , .modal-content strong{
	font-size: 14px !important;
	font-family: "UTM Avo";
}

.breadcrumb{
	top: 120px;
    position: relative;
    background: transparent;
}

.breadcrumb-item a{
	text-transform: capitalize;
}

.breadcrumb li a:hover,.breadcrumb li a:focus {
	color: #efc40d !important;
}

.splashButton {
    font-size: 20px;
    font-size: 2rem;
    background: rgba(0,0,0,0.45);
    border: solid 2px #efc40d;
    color: #fff;
    display: block;
    width: 13em;
    line-height: 3.1em;
    text-transform: uppercase;
    text-align: center;
    float: left;
    cursor: pointer;
    margin: 20px 0;
    position: absolute;
    bottom: 10px;
    right: 30px;
}

.splashButton:hover{
	text-decoration: none;
	color: #fff;

}

#av-category-info .owl-carousel .owl-item{
	width: 225px !important;
}

#av-detail-description-image .item img{
	width: 100%;
	height: 210px;
}

#av-detail-description-image{
	position: relative;
	width: 90%;
	margin: 0 auto;
	margin-top: 50px;
}

#av-detail-description-image .owl-nav{
	display: block;
	position: relative;
	top: -120px;
}

#av-detail-description-image .owl-nav img{
	width: 50px;
}

#av-detail-description-image .owl-nav .owl-prev{
	left: -50px;
	position: absolute;
}


#av-detail-description-image .owl-nav .owl-prev:focus, #av-detail-description-image .owl-nav .owl-next:focus{
	outline: none !important;
}

#av-detail-description-image .owl-nav .owl-next{
		right: -50px;
	position: absolute;
}


/*#av-category-horizontal-slider .owl-item .item img{
	width: 200px !important;
}
*/

</style>

<section id="main-equipment">

<div class="av-container">
	@if($hasChild)

			<section class="nav-bread">
					<ul class="breadcrumb">
				{!! breadcrumbs($id) !!}
					</ul>
				</section>

				<section id="av-category" class="av-category mt200">
				<h1 class="av-title"><span class="st-word">{{ $name }}</span></h1>
				<p class="av-description">{!! $description !!}</p>

				<div id="av-category-info">
					<div id="av-category-slider">

			  <div id="av-category-horizontal-slider" class="owl-carousel owl-theme carousel">
			  @foreach($categories as $category)
			  @php $content = get_field($category, 'image'); @endphp
			  @php $grey_bg = get_field($category, 'grey_bg'); @endphp
			  		<div class="item" >
			  		@if($content)
				  	<img style="object-fit: contain" src="{{ Storage::url($content) }}" alt="{{ $category->name }}">			  			<span>{{ $category->name }}</span>
				  	@endif
				  	</div>
			   @endforeach


				</div>




					</div>
					<div id="av-category-listing">
						<div class="col-md-10 col-md-offset-1">
							<div class="row">
								<div class="col-md-12">
									<ul>
										@foreach($categories as $category)
										<li><a href="{{ $category->url }}">{{ $category->name }}</a>						<!--	@php
							$posts =  app(PostInterface::class)->getByCategory($category->id, 12);

							@endphp

							@if ($posts->count() > 0)
								<ul style="display:none; -webkit-column-count: 3">
						@foreach ($posts->sortBy('created_at') as $post)
								<li><a href="{{ $post->url }}"> {{ $post->name }}</a></li>
						@endforeach
								</ul>
							@endif -->
										</li>


										@endforeach

									</ul>
								</div>
							</div><!-- .row -->


						</div>
					</div>



				</div>

				{{-- <a href="/quick-quote" class="splashButton pull-right">Quick Quote &gt;</a> --}}
			</section>

	@else

			<section class="nav-bread">
					<ul class="breadcrumb">
				{!! breadcrumbs($id) !!}
					</ul>
				</section>
				<section id="av-detail" class="av-category">
				<h1 class="av-title"><span class="st-word">{{ $name }}</span></h1>
				<div style="clear:both"></div>
					@php

	$categories = app(\Botble\Blog\Repositories\Interfaces\CategoryInterface::class)->findOrFail($id);
				@endphp

				@if($image && $description)
				<div class="row">
					<div class="col-md-5">
						<img class="av-large-catalog-image" class="img-responsive" src="{{ Storage::url($image) }}">
					</div>
					<div class="col-md-7">
						<p class="av-description">{!! $description !!}</p>
					</div>
				</div><!-- .row -->

				 @if (defined('GALLERY_MODULE_SCREEN_NAME') && !empty($galleries = gallery_meta_data($categories)))
				<div id="av-detail-description-image" class="row mt30 owl-carousel owl-theme" data-count-item="3" data-navtext="true">

				 @foreach($galleries as $gallery)
				 	<div class="col-md-12 item">
				 		<a class="fancybox" rel="group1" href="{{ Storage::url($gallery['img']) }}"><img class="img-responsive" src="{{ Storage::url($gallery['img']) }}" /></a>
				 	</div>
				 @endforeach

				 </div><!-- .row -->
					@endif
				@endif

				<div id="av-detail-info">
				@if ($posts->count() > 0)
					<div class="row">

						@foreach ($posts->sortBy('created_at') as $post)

					 <div class="col-md-3">
							<div class="av-thumbnail-item">
								<div class="av-border thumb">
									<a href="{{ $post->url }}">
									<img class="img-responsive" src="{{ get_object_image($post->image, 'medium') }}" alt="{{ $post->name }}" />
									<a class="title"> {{ $post->name }} </a>
									</a>
								</div>
							</div>
						</div>

						@if(($loop->index + 1)%4==0)
							</div><div class="row mt30">
						@endif

	<div class="modal fade" id="av-item{{ $post->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
  aria-hidden="true">

  <!-- Add .modal-dialog-centered to .modal-dialog to vertically center the modal -->
  <div class="modal-dialog modal-dialog-centered" role="document">


    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">{!! $post->name !!}</h5>
        <span class="star-rate">
        <span class="fa fa-star checked"></span>
		<span class="fa fa-star checked"></span>
		<span class="fa fa-star checked"></span>
		<span class="fa fa-star checked"></span>
		<span class="fa fa-star"></span>
        </span>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body modal-content">
       <p>{!! nl2br(strip_tags($post->content)) !!}</p>

      </div>
      <!--<div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>-->
    </div>
  </div>
</div>

						 @endforeach


					</div><!-- .row -->
					 @endif
					 <div style="clear:both">&nbsp;</div>
					 {{-- <a href="/quick-quote" class="splashButton pull-right">Quick Quote &gt;</a> --}}
				</div>

				<div style="clear:both">&nbsp;</div>

                <p class="h1 av-title"><span class="st-word">Quick Quote</span></p>
                {!! do_shortcode('[quickquote-form][/quickquote-form]') !!}

				</section>

	@endif

		</div><!-- .container -->


</section><!-- #main -->

<section id="av-our-clients-horizontal2" class="av-container">
			  	<div class="container">
			  		<div class="row">
			  			<div id="our-clients-horizontal-slider2" class="owl-carousel owl-theme">
			  		<div class="item">
				  		<img src="/public/img/audio/logo1.png" alt="logo-ey">
				  	</div>
			  		<div class="item">
			  		<img src="/public/img/audio/logo-02.png" alt="logo-coty" >
			  		</div>
			  		<div class="item">
			  		<img src="/public/img/audio/logo-03.png" alt="logo-viettel">
			  		</div>
			  		<div class="item">
			  		<img src="/public/img/audio/logo-04.png" alt="logo-viags">
			  		</div>
			  		<div class="item">
				  		<img src="/public/img/audio/logo-05.png" alt="logo-phuonglinh">
				  	</div>
				  	<div class="item">
				  		<img src="/public/img/audio/logo-06.png" alt="logo-phuonglinh">
				  	</div>
				  	<div class="item">
				  		<img src="/public/img/audio/logo-07.png" alt="logo-phuonglinh">
				  	</div>

				</div>
			  		</div><!-- .row -->
			  	</div><!-- .container -->

		  	</section>

<script>
	function showSub(o){
		$(o).parent().children('ul').toggle();
	}


		//var that = $(this);
		$(document).ready(function(){
		$("a.fancybox").fancybox({
			openEffect	: 'none',
		    closeEffect	: 'none'
					});

	 let htmlAVServiceLeft = getLightHtmlByPosition('light-type-1-left-off');
	  htmlAVServiceRight = getLightHtmlByPosition('light-type-1-right-off');
	  $("#av-object-first").html(htmlAVServiceLeft);
	  $("#av-object #av-object-first").css('top', '350px');
	  $("#av-object #av-object-last").css('top', '350px');
	  $("#av-object-last").html(htmlAVServiceRight);
		});


		$(".st-word").each(function() {
  // Some Vars
  var elText,
      openSpan = '<span class="first-word">',
      closeSpan = '</span>';

  // Make the text into array
  elText = $(this).text().split(" ");

  // Adding the open span to the beginning of the array
  elText.unshift(openSpan);

  // Adding span closing after the first word in each sentence
  elText.splice(2, 0, closeSpan);

  // Make the array into string
  elText = elText.join(" ");

  // Change the html of each element to style it
  $(this).html(elText);
});

console.log('av-title-length',$(".av-title").length);
	</script>

