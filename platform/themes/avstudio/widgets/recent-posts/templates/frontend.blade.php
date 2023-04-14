@if (is_plugin_active('blog'))
   <div class="widget_archive"><h3>{{ $config['name'] }}</h3>		
		@if(!empty(get_recent_posts($config['number_display'])))
		<ul>
		@foreach(get_recent_posts($config['number_display'], 85) as $post)
<li><a href="{{  $post->url }}"> {{ $post->name }}</a></li>
		@endforeach
		</ul>
		@endif
	</div>	
    
    
@endif
