@php
$yellowText = explode(' ', $catalogName)[0];
@endphp
<div class="av-items-category">
  <h3 class="av-title">{{ $catalogName}}</h3>
  <div class="av-items-wrapper">
    <div class="av-large-img-item">
      <a href="{{ $catalogParentItem->url }}">
        <img class="img-responsive av-thumbnail grayscale lazy"
          data-src="{{ get_object_image($featuredImage, 'featured') }}"
          src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='200'%3E%3Crect width='100%25' height='100%25' fill='%23f0f0f0'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='%23999'%3ELoading...%3C/text%3E%3C/svg%3E">
        <span class="title">
          <span class="yellow">{{ $yellowText }}</span>
          {{explode(' ', $catalogName)[1]}}
        </span>
      </a>
    </div>
    <!--.av-large-img-item-->

    @if(!empty($relatedIds))

    <div class="av-list-thumbnail-items">
      <div class="av-list-by-category owl-carousel" data-items="4" data-margin="15">

        @foreach($relatedIds as $relatedId)
        @php
        $prosoundChildren = get_category_by_id($relatedId);
        @endphp

        @php
        $featuredChildrenImage = get_field($prosoundChildren, 'image');
        @endphp
        <div class="av-thumbnail-item">
          <div class="av-border">
            <a class="av-link" href="{{ $prosoundChildren->url }}">
              <img class="lazy" data-src="{{ get_object_image($featuredChildrenImage, 'featured') }}"
                src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='150'%3E%3Crect width='100%25' height='100%25' fill='%23f0f0f0'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='%23999'%3ELoading...%3C/text%3E%3C/svg%3E">
            </a>
            <a class="title"> {{ $prosoundChildren->name }} </a>
          </div>
        </div>
        @endforeach

      </div>

    </div>
    <!--.av-list-thumbnail-items-->

    @else
    @php
    $equipments = get_posts_by_category($catalogId, 30);
    @endphp
    @if($equipments->count() > 0)

    <div class="av-list-thumbnail-items">
      <div class="av-list-by-category owl-carousel" data-items="4" data-margin="15">

        @foreach($equipments->sortBy('created_at') as $equipment)

        <div class="av-thumbnail-item">
          <div class="av-border">
            <a class="av-link" href="{{ $equipment->url }}">
              <img class="lazy" data-src="{{ get_object_image($equipment->image, 'featured') }}"
                src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='150'%3E%3Crect width='100%25' height='100%25' fill='%23f0f0f0'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='%23999'%3ELoading...%3C/text%3E%3C/svg%3E">
            </a>
            <a class="title"> {{ $equipment->name }} </a>
          </div>
        </div>
        @endforeach

      </div>

    </div>
    <!--.av-list-thumbnail-items-->


    @endif

    @endif
  </div>
  <!--.av-items-wrapper-->
</div>
<!--.av-items-category-->