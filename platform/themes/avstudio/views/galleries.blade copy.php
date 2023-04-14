
<link rel="stylesheet" href="/fancybox/jquery.fancybox.css?v=2.1.7" type="text/css" media="screen" />
 <script type="text/javascript" src="/fancybox/jquery.fancybox.pack.js"></script>
 <script type="text/javascript" src="/fancybox/jquery.mousewheel-3.0.4.pack.js"></script>
<style>
	#lg-share{
		display: none;
	}
	.lg-thumb{
	
	}
	.lg-toolbar .lg-icon{
		font-size: 2.5em;
	}
	.lg-toolbar .lg-icon:hover{
		color: #efc40d;
	}
	.lg-actions{
	      position: relative;
    bottom: 20px;
    left: 10px;
    z-index: 10000;
	}
	.lg-actions .lg-next{
		right: 6%;
	}
	#lg-zoom-in,  #lg-zoom-out ,  #lg-actual-size{
		display: none;
	}
	.filter-button{
		background: transparent;
		color: #fff !important;
		padding: 10px 30px;
		border: none !important;
		border-radius: 0px !important;
	}
	.btn-default.active.focus, .btn-default.active:focus, .btn-default.active:hover,
	.btn-default.active, .btn-default:active, .open>.dropdown-toggle.btn-default,
	.filter-button:hover, .filter-button:active{
		background: transparent !important;
		color: #efc40d !important;
		outline: none !important;
	}
	
	.filter-button.active::before{
		content: '';
		background: url(public/img/123213-09.png) no-repeat top left;
		    width: 120px;
			height: 50px;
			background-size: 100%;
			position: absolute;
			top: -12px;
			left: -5px;
			outline: none;
			
	}
	
	.filter-button{
		position: relative;
	}
	
	.filter-button.active::after{
		content: '';
		background: url(public/img/web_fix_2-09.png) no-repeat top left;
		    width: 120px;
			height: 50px;
			background-size: 100%;
			position: absolute;
			bottom: -8px;
			right: -14px;
			outline: none;
	}
	
	.gallery_product{
		height: 250px;
	}
	.gallery-title
{
    font-size: 36px;
    color: #42B32F;
    text-align: center;
    font-weight: 500;
    margin-bottom: 70px;
}
.gallery-title:after {
    content: "";
    position: absolute;
    width: 7.5%;
    left: 46.5%;
    height: 45px;
    border-bottom: 1px solid #5e5e5e;
}
.filter-button
{
    font-size: 18px;
    border: 1px solid #42B32F;
    border-radius: 5px;
    text-align: center;
    color: #42B32F;
    margin-bottom: 30px;

}
.filter-button:hover
{
    font-size: 18px;
    border: 1px solid #42B32F;
    border-radius: 5px;
    text-align: center;
    color: #ffffff;
    background-color: #42B32F;

}
.btn-default:active .filter-button:active
{
    background-color: #42B32F;
    color: white;
}

.carousel-inner>.item>a>img, .carousel-inner>.item>img, .img-responsive, .thumbnail a>img, .thumbnail>img{
	height: 220px;
	width: 100%;
}
.port-image
{
    width: 100%;
}

.lg-outer .lg{
	margin-left: 20px;
}

.lg-outer .lg-image{
	vertical-align: top !important;
	position: relative;
    top: 120px;
}

.lg-img-wrap{
	float: left;
}

.lg-outer .lg-video-cont{
	vertical-align: top !important;
}

.lg-outer .lg-video{
	top: 94px !important;
}

.lg-sub-html{
	width: 50% !important;
    left: 51% !important;
    top: 77px !important;
    text-align: left;
}

.lg-outer{
	height: 660px !important;
}

.lg-outer.lg-pull-caption-up.lg-thumb-open .lg-sub-html{
	
}

.lg-img-wrap .lg-image{
	width: 100% !important;
	height: 420px !important;
	object-fit: cover !important;
}

.lg-actions .lg-prev:hover:before{
	content: "  ";
	background: url(/public/img/arrow-light-left-hover.png) no-repeat top center;
	width: 50px;
	height: 50px;
	display: block;
	background-size: 30px;
}

.lg-actions .lg-prev:before{
	content: "  ";
	background: url(/public/img/arrow-light-left.png) no-repeat top center;
	width: 50px;
	height: 50px;
	display: block;
	background-size: 30px;
}

.lg-actions .lg-prev:after{
	display: none;
}

.lg-actions .lg-next:before{
	content: "  ";
	background: url(/public/img/arrow-ligh-right.png) no-repeat top center;
	width: 50px;
	height: 50px;
	display: block;
	background-size: 30px;
}

.lg-actions .lg-next:hover:before{
	content: "  ";
	background: url(/public/img/arrow-light-right-hover.png) no-repeat top center;
	width: 50px;
	height: 50px;
	display: block;
	background-size: 30px;
}

.lg-actions .lg-next, .lg-actions .lg-prev{
	background: transparent;
}

.lg-actions .lg-prev{
	left: 50%;
    margin-left: -700px;
}

.lg-actions .lg-next{
	left: 50%;
    margin-left: 600px;
}

.lg-sub-html {
    width: 44.5%;
    left: 55.5%;
    top: 15%;
    text-align: left;
}

.lg-thumb-outer{
	width: 1170px !important;
    overflow: hidden;
    float: none;
    position: relative;
    left: 50%;
    margin-left: -590px;
    
}

.lg-outer .lg-thumb{
	/*margin-left: 100px;*/

}

.lg-outer .lg-img-wrap{
	top: -30px;
}

.lg-outer .lg-thumb-item.active, .lg-outer .lg-thumb-item:hover{
	color: #efc40d !important;
}

.lg-sub-html h4{
	font-size: 2.2em;
	text-transform: uppercase;
	color: #efc40d;
}

.lg-sub-html p{
	font-size: 1.2em;
}
</style>
<section id="main">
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

<div class="container mt30">
		<div class="row">
			<div class="col-md-10 col-md-offset-1">
				<section id="av-porfolio" class="av-container">
				<p class="av-description"><span class="yellow">Audio Visual Vietnam</span> AV Vietnam provides wide range of solutions for your events includes:</p>
						<div id="av-porfolio-info">
		
		 
        <div class="row">
      
        <div align="center" style="position: relative;">
            <button class="btn btn-default filter-button active" data-filter="all">&nbsp;&nbsp;All&nbsp;&nbsp;</button>
            @foreach ($galleries as $title)
            <button class="btn btn-default filter-button" data-filter="group{{ $title->id }}">{{ $title->name }}</button>
            @endforeach
         
        </div>
        <br/>


		<div id="lightgallery">
		 @if (isset($galleries) && !$galleries->isEmpty())
		 
		
		 	@foreach ($galleries as $gallery)
		 	@php 
		 	$photos = gallery_meta_data($gallery);
		 
		 	@endphp
		 	
		 	@if (defined('PHOTOS_MODULE_SCREEN_NAME') && !empty($photos = gallery_meta_data($gallery)))
		 		@foreach ($photos as $photo)
		 	<div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter group{{ $gallery->id }}" data-src="{{ get_object_image( $photo['img'], 'medium') }}">
	           
	            <a class="fancybox" rel="group{{ $gallery->id }}" href="{{ get_object_image($photo['img'], 'large') }}" title="{{ $photo['description'] }}">
                <img src="{{ get_object_image($photo['img'], 'medium') }}" class="img-responsive grayscale">
					<span class="title">
				  			<span class="name">{{ $photo['description'] }}</span>				  	
				  	</span>
	            </a>
            </div>
           	 @endforeach
            
            @endif
            
             @endforeach		 
		 @endif
		
        </div>
    
        	</div>
		</div>
        
        
			</section>
			</div>
		
			
		</div><!-- .row -->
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
	
	
	/*	$(".gallery_product").hover(function(){
				
				$(this).children("a").children('.title').show();
				//$(this).children("a").children('.title').show("slide", { direction: "left" }, 1000);
			}, function(){
				//$(this).closest(".col-md-3").children(".live-border").remove();
				$(this).children("a").children('.title').hide();
				//	$(this).children("a").children('.title').hide("slide", { direction: "left" }, 1000);
			});
		*/	
		//var that = $(this);
		$(document).ready(function(){
		
			
			$(".gallery_product a").each(function(){
				
			//$(this).insertBefore('<div class="live-border"><div class="border top"><div class="bar"></div></div><div class="border right"><div class="bar"></div></div><div class="border bottom"><div class="bar"></div></div><div class="border left"><div class="bar"></div></div></div>');	
				
				$(this).hover(function(){
					$(this).liveBorder({
            top: true, 
            right: true, 
            bottom: true, 
            left: true
					});
				//$(this).closest(".col-md-3").parent().css('margin-bottom','-1px');
				$(this).children('.title').show();
				$(this).children('img').removeClass('grayscale');
				$(this).children('img').addClass('grayscale-hover');
				}, function(){
				$(this).children('.title').hide();	
				$(this).appendTo($(this).closest(".gallery_product"));
				$(this).parent().find(".live-border").remove();
				$(this).children('img').removeClass('grayscale-hover');
				$(this).children('img').addClass('grayscale');
				//$(this).closest(".col-md-3").parent().css('margin-bottom','0px');
				//$(this).closest(".col-md-3").parent().next().css('margin-top','30px');
		
					
				});
		

			});
		});
			
			
			
	</script>

<script>
	$(document).ready(function(){
 $('.gallery_product').children('a').attr('rel','groupAll');
    $(".filter-button").click(function(){
        var value = $(this).attr('data-filter');
        
        if(value == "all")
        {
            //$('.filter').removeClass('hidden');
            $('.filter').show('1000');
            $('.gallery_product').children('a').attr('rel','groupAll');
        }
        else
        {
	        $('.'+value).children('a').attr('rel',value);
//            $('.filter[filter-item="'+value+'"]').removeClass('hidden');
//            $(".filter").not('.filter[filter-item="'+value+'"]').addClass('hidden');
            $(".filter").not('.'+value).hide('3000');
            $('.filter').filter('.'+value).show('3000');
            
        }
        if ($(".filter-button").removeClass("active")) {
	$(this).removeClass("active");
		}
		$(this).addClass("active");
    });
    
    



});



 $(document).ready(function() {
       /* $("#lightgallery").lightGallery({
	        width: '55.5%',
			height: '100%',
			//addClass: 'fixed-size',
			//appendSubHtmlTo: '.lg-item',
			//subHtmlSelectorRelative: true
        }); 
        */
        
        $("a.fancybox").fancybox({
		openEffect	: 'none',
		closeEffect	: 'none'
	});
     /* $("a.group").fancybox({
		'transitionIn'	:	'elastic',
		'transitionOut'	:	'elastic',
		'speedIn'		:	600, 
		'speedOut'		:	200, 
		'overlayShow'	:	false
	});*/
    });
    
    let htmlAVServiceLeft = getLightHtmlByPosition('light-type-1-left-off');
	  htmlAVServiceRight = getLightHtmlByPosition('light-type-1-right-off');
	  $("#av-object-first").html(htmlAVServiceLeft);
	  $("#av-object-last").html(htmlAVServiceRight);
	   $("#av-object #av-object-first").css('top', '350px');
	  $("#av-object #av-object-last").css('top', '350px');
	  
	  $(".lg-outer").append('<div class="lg-information"></div>');
    
    
    $("#project3").remove();

</script>

<!--<script src="https://cdn.jsdelivr.net/picturefill/2.3.1/picturefill.min.js"></script>
        <script src="/public/dist/js/lightgallery-all.js"></script>
         <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-mousewheel/3.1.13/jquery.mousewheel.min.js"></script>-->