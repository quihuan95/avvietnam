@php
use Botble\Video\Models\Video;
@endphp
<style>
	label{
		font-size: 1.2em;
	}
	.av-category h1.av-title:nth-word(0){
		color: #000 !important;
	}

    #av-category-info{
        padding: 0px 30px;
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

.playYoutube{
	cursor: pointer;
}

#player{
	margin:  0 auto;
	display: block;
}

.playYoutube:hover::after {
    zoom: 1;
    filter: alpha(opacity=100);
    opacity: 1;
    z-index: 10;
}

.playYoutube::after{
	content: "";
    position: absolute;
    top: 40%;
    left: 50%;
    transform: translate(-50%,-50%);
    -ms-transform: translate(-50%,-50%);
    -o-transform: translate(-50%,-50%);
    -moz-transform: translate(-50%,-50%);
    -webkit-transform: translate(-50%,-50%);
    background: url(/public/img/square-play.png) no-repeat 50% 50%;
    width: 18%;
    height: 0;
    padding-top: 75%;
    background-size: contain;
    filter: alpha(opacity=0);
    opacity: 0;
    -webkit-transition: opacity 150ms ease-in-out;
    -moz-transition: opacity 150ms ease-in-out;
    -ms-transition: opacity 150ms ease-in-out;
    -o-transition: opacity 150ms ease-in-out;
    transition: opacity 150ms ease-in-out;
}

.yotu-video-title {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    word-wrap: break-word;
    position: relative;
    display: block;
    background: #000;
    opacity: 0.8;
    padding: 5px !important;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    margin-bottom: 10px!important;
    text-align: center;
    margin-top: 3px;
    font-size: 1.2em;
}

#av-item-video .modal-body{
	background: #000;
	padding: 0px;
}

#av-item-video .modal-footer{
	background: #000;
}

.modal-header{
	padding: 0px;
}
</style>
<section id="main-equipment">

<div class="av-container mt60">


			<section class="nav-bread">
					<ul class="breadcrumb">
				<li class="breadcrumb-item"> <a title="Trang chủ" href="/"><i class="glyphicon glyphicon-home"></i> home </a> </li> <li class="breadcrumb-item"> <a title="Video display" href="/video">Video</a> </li>
					</ul>
				</section>

				<section id="av-video" class="av-category">
				<h1 class="av-title"><span class="st-word">Video</span></h1>
				<p class="av-description"></p>

				<div id="av-category-info">

	<div class="modal fade" id="av-item-video" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
  aria-hidden="true">

  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">


    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle"></h5>

      <div class="modal-body">
     		 <div id="player"></div>

      </div>
      <div class="modal-footer">
                    <button style="color: #fff" type="button" class="btn btn-link" data-dismiss="modal">CLOSE</button>
                </div>

    </div>
  </div>
</div>
	</div>

					@php
					$videos = Video::all();
					@endphp

					<div class="row mt60">
						@if(!empty($videos))
						 @foreach($videos->sortByDesc("created_at") as $video)

						@php if ($loop->index == 0) {
							$firstVideo =  $video->url;
							}
						@endphp

						<div class="col-md-4">
							<a data-toggle="modal" data-target="#av-item-video" class="playYoutube" onclick="playVideo(this)" data-video-id="{{ $video->url }}"><img class="img-responsive grayscale" src="{{ getThumbYoutube($video->url) }}"></a>
							<h3 class="yotu-video-title">{{ $video->name }}</h3>
						</div>
						 @endforeach
						@endif
					</div><!-- .row -->

				</div>
			</section>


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

      var tag = document.createElement('script');

      tag.src = "https://www.youtube.com/iframe_api";
      var firstScriptTag = document.getElementsByTagName('script')[0];
      firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);


      var player;
      var firstVideo = '{{ $firstVideo }}';

      function onYouTubeIframeAPIReady() {
        player = new YT.Player('player', {
          height: '600',
          width: '100%',
          videoId: firstVideo,
          playerVars: {'feature': 'oembed', 'autoplay': 0, 'controls': 1,'autohide':1,'wmode':'opaque', 'modestbranding':1, 'showinfo': 0 },
          events: {
           // 'onReady': onPlayerReady,
            'onStateChange': onPlayerStateChange
          }
        });
      }

      function onPlayerReady(event) {
        event.target.playVideo();
      }

      var done = false;
      function onPlayerStateChange(event) {
        if (event.data == YT.PlayerState.PLAYING && !done) {
         // setTimeout(stopVideo, 6000);
          done = true;
        }
      }
      function stopVideo() {
        player.stopVideo();
      }

      function playVideo(o){
	      player.loadVideoById($(o).attr('data-video-id'))
      }


    </script>
