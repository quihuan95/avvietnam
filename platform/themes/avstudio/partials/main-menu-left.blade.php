<ul {!! $options !!}>
    @foreach ($menu_nodes as $key => $row)
    <li class="{{ $row->css_class }} @if ($row->url == Request::url()) active @endif  @if ($row->has_child) menu-large dropdown @endif">
        <a href="{{ $row->url }}" target="{{ $row->target }}" @if($row->has_child) class="dropdown-toggle" data-toggle="" @endif>
            @if ($row->icon_font)<i class='{{ trim($row->icon_font) }}'></i> @endif{{ $row->title }}
          
        </a>
        @if ($row->has_child)
            {!!
                Menu::generateMenu([
                    'slug'      => $menu->slug,
                    'view'      => 'main-menu-left',
                    'options'   => ['class' => 'dropdown-menu megamenu row'],
                    'parent_id' => $row->id,
                ])
            !!}
        @endif
    </li>
    @endforeach
</ul>
