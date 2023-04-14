@php
$yellowText = explode(' ', $catalogName)[0];
@endphp
<div class="av-items-category">
    <h2 class="av-title">{{ $catalogName}}</h2>
    <div class="av-items-wrapper">
          <div class="av-large-img-item">
            <a href="{{ $catalogParentItem->url }}">
            <img class="img-responsive av-thumbnail grayscale" src="{{ get_object_image($featuredImage, 'featured') }}">
            <span class="title">
            <span class="yellow">{{ $yellowText }}</span>
            {{explode(' ', $catalogName)[1]}}
            </span>
            </a>
          </div><!--.av-large-img-item-->

          @if(!empty($relatedIds))

          <div class="av-list-thumbnail-items">
            <div
                class="av-list-by-category owl-carousel"
                data-items="4"
                data-margin="15">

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
                   <img src="{{ get_object_image($featuredChildrenImage, 'featured') }}">
                  </a>
                   <a class="title"> {{ $prosoundChildren->name }} </a>
                </div>
               </div>
           @endforeach

             </div>

          </div><!--.av-list-thumbnail-items-->

          @else
            @php
             $equipments  =  get_posts_by_category($catalogId, 30);
            @endphp
            @if($equipments->count() > 0)

                <div class="av-list-thumbnail-items">
                    <div
                        class="av-list-by-category owl-carousel"
                        data-items="4"
                        data-margin="15">

                  @foreach($equipments->sortBy('created_at') as $equipment)

                      <div class="av-thumbnail-item">
                        <div class="av-border">
                          <a class="av-link" href="{{ $equipment->url }}">
                           <img src="{{ get_object_image($equipment->image, 'featured') }}">
                          </a>
                           <a class="title"> {{ $equipment->name }} </a>
                        </div>
                       </div>
                   @endforeach

                     </div>

                  </div><!--.av-list-thumbnail-items-->


             @endif

          @endif
    </div><!--.av-items-wrapper-->
</div><!--.av-items-category-->
