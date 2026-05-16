@php
use Botble\Blog\Repositories\Interfaces\PostInterface;
@endphp
<script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js"></script>
<style>
	@media only screen and (max-width: 768px){
		.nav-bread{
			margin-top: 50px !important;
		}
		.post__content img{
			width: 100%;
			height: auto;
		}
	}
	.av-category h1.av-title:nth-word(0){
		color: #000 !important;
	}
	.post__title a{
		color: #efc40d;
	}


	.post__content a:hover{
		color: #efc40d !important;
	}

    .post__content p,  .post__content span{
        font-family: "UTM Avo" !important;
        color: #fff !important;
        font-size: 16px !important;
        line-height: 26px !important;
    }

    .post__content ul li{
        list-style: desc;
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
	padding: 15px 0px !important;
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

.av-category h1.av-title:after{
	background: none;
}

.av-category h1.av-title{
	margin-top: 0px;
}
.widget_archive{
	margin-bottom: 30px;
}

.widget_archive h3{
	font-size: 1.8em;
	text-transform: uppercase;
	margin-top: 0px;

}

.post__content h1 span{
	font-size: 30px !important;
}

.content_post img {
    width: auto !important;
    height: auto !important;
    max-width: 100%;
}

</style>

<section id="main-equipment">

<div class="container mt60">

		<div class="row">


			<div class="col-md-12 col-md-offset-0">
			<section class="nav-bread">
					<ul class="breadcrumb">
			 {!! breadcrumbs(85) !!}
					</ul>
				</section>

			<section id="av-category" class="av-category">



				<div id="av-category-info">
					<div class="row">
						<div class="col-md-9 content_post">

                    	<div class="post__content">
                    			<h1 class="av-title"><span class="st-word">{{ $post->name }}</span></h1>
                    			<span class="post__created-at"><i class="ion-clock"></i><a href="#">{{ date_from_database($post->created_at, 'M d, Y') }}</a></span>
                            @if (defined('GALLERY_MODULE_SCREEN_NAME') && !empty($galleries = gallery_meta_data($post)))
                                {!! render_object_gallery($galleries, ($post->categories()->first() ? $post->categories()->first()->name : __('Uncategorized'))) !!}
                            @endif
                            <p>{{ $post->description }}</p>
                            {!! $post->content !!}
                    
                             @if (!$post->tags->isEmpty())
                                    <span class="post__tags"><i class="ion-pricetags"></i>
                                        @foreach ($post->tags as $tag)
                                            <a href="{{ $tag->url }}">{{ $tag->name }}</a>
                                        @endforeach
                                    </span>
                                @endif
                            <div class="fb-like" data-href="{{ Request::url() }}" data-layout="standard" data-action="like" data-show-faces="false" data-share="true"></div>
                        </div>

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

{!! Theme::partial('clients') !!}

