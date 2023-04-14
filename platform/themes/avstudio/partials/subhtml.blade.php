<style>
	
	#list-porfolio li{
		list-style-type: none;
		font-size: 1.2em !important;
		position: relative;
		line-height: 2.5em;
	}
	
	#list-porfolio li:before{
		    content: '';
			background: url(/public/img/v-ft.png) no-repeat;
			width: 16px;
			height: 16px;
			background-size: contain;
			position: absolute;
			left: -27px;
			top: 15px;
	}
	
	#list-porfolio li span{
		color: #efc40d;
		font-weight: normal;
		font-size: 1.2em;
	}
</style>
<h4>{{ $gallery->name }}</h4>
<p>&nbsp;</p> 
<p> {!! nl2br($gallery->description) !!}</p>
@php $content = get_field($gallery, 'venue'); @endphp
@php $audience = get_field($gallery, 'audience'); @endphp
<p>&nbsp;</p> 
<ul id="list-porfolio" style="list-style-type: none;">
	<li><span>Venue</span>: {{ $content }}</li>
	<li><span>Audience</span>: {{ $audience }}</li>
</ul>