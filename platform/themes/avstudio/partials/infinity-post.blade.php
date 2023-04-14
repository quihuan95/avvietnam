@if ($posts->count() > 0)
		 
    @foreach ($posts as $post)
        <article class="post post__horizontal mb-40 clearfix item-box col-md-4">
           	<div class="post__thumbnail">
	           	<a href="/{{ $post->url }}" class="post__overlay">
	            @if($post->image)
                <img class="img-responsive" src="{{ get_object_image($post->image, 'medium') }}" alt="{{ $post->name }}">
                @endif
                </a>
            </div>
            
            <div class="post__content-wrap">
                <header class="post__header">
                    <h3 class="post__title"><a href="{{ $post->url }}">{{ $post->name }}</a></h3>
                    <div class="post__meta"><span class="post__created-at"><i class="ion-clock"></i><a href="#">{{ date_from_database($post->created_at, 'M d, Y') }}</a></span>
                       
                       
                </header>
                <div class="post__content">
                    <p data-number-line="4">{{ $post->description }}</p>
                </div>
            </div>
            	
           
        </article>
    @endforeach
    
@endif