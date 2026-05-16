<?php 
use Botble\Blog\Repositories\Interfaces\PostInterface;
?>

<script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js"></script>
<script src="https://unpkg.com/imagesloaded@4/imagesloaded.pkgd.min.js"></script>
<style>
	.av-category h1.av-title:nth-word(0){
		color: #000 !important;
	}
	.post__title a{
		color: #efc40d;
		font-size: 16px;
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
	.post__content p{
		font-size: 16px;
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

<div class="av-container mt60">

		<div class="row">
		
		
			<div class="col-md-10 col-md-offset-1">
			<section class="nav-bread">
					<ul class="breadcrumb">
				<?php echo breadcrumbs($id); ?>

					</ul>
				</section>
			
				<section id="av-category" class="av-category">
				<h1 class="av-title"><span class="st-word"><?php echo e($name); ?></span></h1>
				<p class="av-description"><?php echo e($description); ?></p>
				
				<div id="av-category-info">
					<div class="row">
						<div class="col-md-9">
		<?php if($posts->count() > 0): ?>
		 <div class="row grid ajax_scroll row-item-box">
    <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="post post__horizontal mb-40 clearfix item-box col-md-4">
           	<div class="post__thumbnail">
	           	<a href="<?php if(isset($postByDate)): ?>/<?php endif; ?><?php echo e($post->url); ?>" class="post__overlay">
	            <?php if($post->image): ?>
                <img class="img-responsive" src="<?php echo e(get_object_image($post->image, 'medium')); ?>" alt="<?php echo e($post->name); ?>">
                <?php endif; ?>
                </a>
            </div>
            
            <div class="post__content-wrap">
                <header class="post__header">
                    <h3 class="post__title"><a href="<?php if(isset($postByDate)): ?>/<?php endif; ?><?php echo e($post->url); ?>"><?php echo e($post->name); ?></a></h3>
                    <div class="post__meta"><span class="post__created-at"><i class="ion-clock"></i><a href="#"><?php echo e(date_from_database($post->created_at, 'M d, Y')); ?></a></span>
                       
                       
                </header>
                <div class="post__content">
                    <p data-number-line="4"><?php echo e($post->description); ?></p>
                </div>
            </div>
            	
           
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div><!-- .row -->
    
   <div class="col-md-12">
     <div class="row time-post text-center">
         <a id="inifiniteLoader">
            <div class='pt-sm text-center'><i class='fa fa-spinner fa-spin fa-4x fa-fw' aria-hidden='true'></i></div>
         </a>
     </div>
 </div>
     
<?php else: ?>
    <div class="alert alert-warning">
        <p><?php echo e(__('There is no data to display!')); ?></p>
    </div>
<?php endif; ?>
						</div>
						<div class="col-md-3">
							<div class="page-sidebar">
						<?php echo dynamic_sidebar('primary_sidebar'); ?>

				
							</div>
						</div>
					</div><!-- .row -->
					
					
				</div>	
			</section>
			</div>
		
			
		</div><!-- .row -->
		
		</div><!-- .container -->
		
	
</section><!-- #main -->

<?php echo Theme::partial('clients'); ?>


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

 <?php if(!isset($postByDate)): ?>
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
<?php endif; ?>

<?php /**PATH /www/wwwroot/avvietnam.com/platform/themes/avstudio/views/news.blade.php ENDPATH**/ ?>