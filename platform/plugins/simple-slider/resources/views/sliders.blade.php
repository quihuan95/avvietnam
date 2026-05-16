@if (count($sliders) > 0)

<div id="banner" class="owl-carousel owl-theme carousel" data-single="true" data-auto-play="true">
    @foreach($sliders as $slider)
    <div class="item">
        <a href="{{ $slider->link }}"><img rel="preload" as="image" fetchpriority="high"
                src="{{ get_object_image($slider->image) }}" alt="{{ $slider->title }}"></a>
    </div>
    @endforeach

</div>

@endif