@php
use Botble\Blog\Repositories\Interfaces\PostInterface;
@endphp
<style>
	label{
		font-size: 1.2em;
	}
	.container-checkbox{
		font-size: auto !important;
	}
	.av-category h1.av-title:nth-word(0){
		color: #000 !important;
	}

	.office::after{
		left: -20px;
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

</style>


<section id="main-equipment">

<div class="container mt60">

		<div class="row">


			<div class="col-md-10 col-md-offset-1">
			<section class="nav-bread">
					<ul class="breadcrumb">
				<li class="breadcrumb-item"> <a title="Trang chủ" href="/"><i class="glyphicon glyphicon-home"></i> home </a> </li> <li class="breadcrumb-item"> <a title="Video display" href="/quick-quote">Quick Quotes</a> </li>
					</ul>
				</section>

				<section id="av-category" class="av-container av-category">
				<h1 class="av-title"><span class="st-word">Quick Quotes</span></h1>
				<p class="av-description"></p>



				<div id="av-category-info">
					{!! do_shortcode('[quickquote-form][/quickquote-form]') !!}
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
	function showSub(o){
		$(o).parent().children('ul').toggle();
	}
	$(document).ready(function(){

		/*$("#av-detail-info .item").hover(function(){

				$(this).children(".thumb").children("a").children('.title').slideDown();
				//$(this).children("a").children('.title').show("slide", { direction: "left" }, 1000);
			}, function(){
			//$(this).closest(".col-md-3").children(".live-border").remove();
				$(this).children(".thumb").children("a").children('.title').slideUp();
				//	$(this).children("a").children('.title').hide("slide", { direction: "left" }, 1000);
			});

			*/

			$("#av-detail-info .item").each(function(){
				$(this).hover(function(){
					$(this).liveBorder({
            top: true,
            right: true,
            bottom: true,
            left: true
					});
				//$(this).closest(".col-md-3").parent().css('margin-bottom','-1px');
				}, function(){
				$(this).appendTo($(this).closest(".col-md-3"));
				$(this).parent().find(".live-border").remove();
				//$(this).closest(".col-md-3").parent().css('margin-bottom','0px');
				//$(this).closest(".col-md-3").parent().next().css('margin-top','30px');


				});


			});
		});

		//var that = $(this);
		$(document).ready(function(){


			$("#av-category-horizontal-slider .item").hover(function(){

				$(this).children("a").children('.title').slideDown();
				//$(this).children("a").children('.title').show("slide", { direction: "left" }, 1000);
			}, function(){
			//$(this).closest(".col-md-3").children(".live-border").remove();
				$(this).children("a").children('.title').slideUp();
				//	$(this).children("a").children('.title').hide("slide", { direction: "left" }, 1000);
			});

			$("#av-category-horizontal-slider .item").each(function(){
				$(this).hover(function(){
					$(this).liveBorder({
            top: true,
            right: true,
            bottom: true,
            left: true
					});
				//$(this).closest(".col-md-3").parent().css('margin-bottom','-1px');
				}, function(){
				$(this).appendTo($(this).closest(".owl-item"));
				 $(this).parent().find(".live-border").remove();
				//$(this).closest(".col-md-3").parent().css('margin-bottom','0px');
				//$(this).closest(".col-md-3").parent().next().css('margin-top','30px');


				});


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



