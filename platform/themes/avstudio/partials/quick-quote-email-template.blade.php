    <p>{{ trans('plugins/contact::contact.tables.time') }}: <i>{{ $created_at }}</i></p>
    <p>{{ trans('plugins/contact::contact.tables.full_name') }}: <i>{{ $first_name }}</i> <i>{{ $last_name }}</i></p>
    <p>{{ trans('plugins/contact::contact.tables.email') }}: <i><a href="mailto:{{ $email }}">{{ $email }}</a></i></p>
    <p>{{ trans('plugins/contact::contact.tables.phone') }}: <i>@if ($phone) <a href="tel:{{ $phone }}">{{ $phone }}</a> @else N/A @endif</i></p>
    <p>{{ trans('plugins/contact::contact.tables.address') }}: <i>{{ $company ? $company : 'N/A' }}</i></p>
    <p>Event Location: <i>{{ $event_location ? $event_location : 'N/A' }}</i></p>
    <p>Venue Name: <i>{{ $venue_name ? $venue_name : 'N/A' }}</i></p>
    <p>Event Startdate: <i>{{ $event_startdate ? $event_startdate : 'N/A' }}</i></p>
    <p>Event Finishdate: <i>{{ $event_finishdate ? $event_finishdate : 'N/A' }}</i></p>
    <p>Attach: <i>{!! $attach ? '<a href="'.route('quote.download', [$id]).'"> Download </a>' : 'N/A' !!}</i></p>
    <p>Services: 
    <ul>
    @php 
    if($services){
    $services = explode(',', $services);
		 foreach($services as $service):
		 	echo '<li> - ' . \Botble\Quickquote\Models\Services::find($service)->name .'</li>';
		 endforeach;
		 
	}	 
    @endphp
    </ul>
   
    
    </p>
    <p>Revevei: 
    <ul>
    @php 
    if($receive){
    $receives = explode(',', $receive);
		 foreach($receives as $receive):
		 	echo '<li> - ' . \Botble\Quickquote\Models\Receive::find($receive)->name .'</li>';
		 endforeach;
		 
	}	 
    @endphp
    </ul></p>
    <p>{{ trans('plugins/contact::contact.tables.content') }}:</p>
    <pre class="message-content">{{ $note ? $note : '...' }}</pre>

