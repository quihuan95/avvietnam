@php 
use Botble\Blog\Repositories\Interfaces\PostInterface;
@endphp

<script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js"></script>
<script src="https://unpkg.com/imagesloaded@4/imagesloaded.pkgd.min.js"></script>
<style>
	.av-category h1.av-title:nth-word(0){
		color: #000 !important;
	}
	.post__title a{
		color: #efc40d;
	}
	
	.mb-40{
		margin-bottom: 40px;
	}
	
	.post__thumbnail img{
		width: 100%;
	}
	
	.post__created-at a{
		color: #696767;
	}			
	
	.av-category{
		height: auto;
	}
	
	.post__content{
		text-align: justify;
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

#av-category-info{
	padding: 30px 0px !important;
}

.page-sidebar ul{
	padding-left: 0px;
}

.page-sidebar ul li {
    padding: 5px;
    list-style-type: none;
    border-bottom: solid 1px #4f4b4b;
}

.page-sidebar ul li a{
	color: #fff;
}

.page-sidebar ul li a:hover{
	color: #efc40d;
	text-decoration: none;
}

.widget_archive{
	margin-bottom: 30px;
}

.widget_archive h3{
	font-size: 1.8em;
	text-transform: uppercase;
	margin-top: 0px; 

}

#inifiniteLoader{
	display: none;
	height: 80px;
	width: 100%;
}


</style>

<section id="main-equipment">

<div class="container mt60">

		<div class="row">
		
		
			<div class="col-md-10 col-md-offset-1">
			<section class="nav-bread">
					<ul class="breadcrumb">
				{!! breadcrumbs($id) !!}
					</ul>
				</section>
			
				<section id="av-category" class="av-container av-category">
				<h1 class="av-title"><span class="st-word">{{ $name }}</span></h1>
				<p class="av-description">{{ $description }}</p>
				
				<div id="av-category-info">
					<div class="row">
						<div class="col-md-9">
		@if ($posts->count() > 0)
		 <div class="row grid ajax_scroll row-item-box">
    @foreach ($posts as $post)
        <div class="post post__horizontal mb-40 clearfix item-box col-md-4">
           	<div class="post__thumbnail">
	           	<a href="@if(isset($postByDate))/@endif{{ $post->url }}" class="post__overlay">
	            @if($post->image)
                <img class="img-responsive" src="{{ get_object_image($post->image, 'medium') }}" alt="{{ $post->name }}">
                @endif
                </a>
            </div>
            
            <div class="post__content-wrap">
                <header class="post__header">
                    <h3 class="post__title"><a href="@if(isset($postByDate))/@endif{{ $post->url }}">{{ $post->name }}</a></h3>
                    <div class="post__meta"><span class="post__created-at"><i class="ion-clock"></i><a href="#">{{ date_from_database($post->created_at, 'M d, Y') }}</a></span>
                       
                       
                </header>
                <div class="post__content">
                    <p data-number-line="4">{{ $post->description }}</p>
                </div>
            </div>
            	
           
        </div>
    @endforeach
      </div><!-- .row -->
    
   <div class="col-md-12">
     <div class="row time-post text-center">
         <a id="inifiniteLoader">
            <div class='pt-sm text-center'><i class='fa fa-spinner fa-spin fa-4x fa-fw' aria-hidden='true'></i></div>
         </a>
     </div>
 </div>
     
@else
    <div class="alert alert-warning">
        <p>{{ __('There is no data to display!') }}</p>
    </div>
@endif
						</div>
						<div class="col-md-3">
							<div class="page-sidebar">
						{!! dynamic_sidebar('primary_sidebar') !!}
				
							</div>
						</div>
					</div><!-- .row -->
					
					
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

$(document).ready(function () {
 var $container = $('.row-item-box');
    
   $container.imagesLoaded()
  .done( function( instance ) {
    console.log('all images successfully loaded');
     $container.masonry({
            itemSelector: '.item-box',
            columnWidth: '.item-box',
            transitionDuration: '0.3s'
        });
  })
  .fail( function() {
    console.log('all images loaded, at least one is broken');
  })
  .progress( function( instance, image ) {
    var result = image.isLoaded ? 'loaded' : 'broken';
   // console.log( 'image is ' + result + ' for ' + image.img.src );
  });
});
</script>

 @if(!isset($postByDate))
<script>

$(window).on('load',function () {
      
     $(document).ready(function () {
	     
	     
      
         var api = "/load/api/get-post-count";
          
         $.get(api, function (data) {
	         
             var max_page = data.maxpost;
             var count = 2;
             var total = max_page;
             
   
             $(window).scroll(function () {
	      if($(window).scrollTop() + $(window).height() > $(document).height() - 300) {
		        
		 //  if($(window).scrollTop() >= $('.row-item-box').offset().top + $('.row-item-box').outerHeight() - window.innerHeight) {
            //  if ($(window).scrollTop() >= $(document).height() - $(window).height() - 300) {
                     if (count > total) {
                         return false;
                     } else {
	                    // alert(count);
	                    console.log('count', count);
                         loadFeed(count);
                     }
                     count++;
                 }
             });
             
         });
          
  
         function loadFeed(pageNumber) {
          
     
             $('a#inifiniteLoader').show('fast');
              
             var curURL = "/load/api/get-post";
   
             $.ajax({             
                 url: curURL, 
                 type: 'GET',
                 data: {page: pageNumber},
                  
        
                 success: function (html) {
	                 
	                // console.log('html', html.html);
				
                     render(html.html);
                 }
             });
             return false;
         }

         function render(item_html) {
             var el = jQuery(item_html);
       setTimeout(function() {
           // $('#masonry').append(el).masonry('appended', el, true);
           $('.row-item-box').append(el).masonry('appended', el, true);
           $('a#inifiniteLoader').hide('1000');
        }, 1000);
        
        
             
           
         }
     });
 });
</script>
@endif

