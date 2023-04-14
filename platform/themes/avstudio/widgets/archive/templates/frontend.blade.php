@php
$localeCode =  (Config::get('app.locale') == 'vi')? 'vi_VN': 'en_US';
$results = DB::table('posts AS p')
				->select(
							DB::raw("DATE_FORMAT(p.created_at, '%M %Y') as article"),
							DB::raw("DATE_FORMAT(p.created_at, '%m') as m"),
							DB::raw("DATE_FORMAT(p.created_at, '%Y') as y"),
							DB::raw("COUNT( p.id ) AS total")
							)
						->join('post_categories', 'post_categories.post_id', '=', 'p.id')
						->join('categories', 'post_categories.category_id', '=', 'categories.id')
						->join('language_meta as l', 'l.reference_id', '=', 'p.id')
						->where('post_categories.category_id', ($localeCode == 'en_US')?85:140)
						->where('l.reference_type', 'Botble\Blog\Models\Post')
						->where('l.lang_meta_code', $localeCode)
						->groupBy(DB::raw("DATE_FORMAT(p.created_at, '%Y%m' )"))
						//->groupBy(DB::raw("YEAR(p.created_at), MONTH(p.created_at)"))
						->orderBy('p.created_at','desc')
						->limit($config['limit'])
						->get();


@endphp
<div id="archives-2" class="widget_archive"><h3>{{ $config['name'] }}</h3>
		@if(!empty($results))
		<ul>
		@foreach($results as $result)
<li><a href="/{{ $result->y }}/{{ $result->m }}"> {{ $result->article }} ({{ $result->total }})</a></li>
		@endforeach
		</ul>
		@endif
</div>
