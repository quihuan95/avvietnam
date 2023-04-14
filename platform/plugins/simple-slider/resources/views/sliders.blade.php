@if (count($sliders) > 0)
    
    <div id="banner" class="owl-carousel owl-theme carousel" data-single="true" data-auto-play="true">
     @foreach($sliders as $slider)
    <div class="item">
    	<a href="{{ $slider->link }}"><img src="{{ get_object_image($slider->image) }}" alt="{{ $slider->title }}"></a>
    </div>
    @endforeach
    
   </div>
    
@endif