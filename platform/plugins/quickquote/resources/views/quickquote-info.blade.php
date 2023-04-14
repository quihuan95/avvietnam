@if ($contact)
    <p>{{ trans('plugins/contact::contact.tables.time') }}: <i>{{ $contact->created_at }}</i></p>
    <p>{{ trans('plugins/contact::contact.tables.full_name') }}: <i>{{ $contact->first_name }}</i> <i>{{ $contact->last_name }}</i></p>
    <p>{{ trans('plugins/contact::contact.tables.email') }}: <i><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></i></p>
    <p>{{ trans('plugins/contact::contact.tables.phone') }}: <i>@if ($contact->phone) <a href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a> @else N/A @endif</i></p>
    <p>{{ trans('plugins/contact::contact.tables.address') }}: <i>{{ $contact->company ? $contact->company : 'N/A' }}</i></p>
    <p>Event Location: <i>{{ $contact->event_location ? $contact->event_location : 'N/A' }}</i></p>
    <p>Venue Name: <i>{{ $contact->venue_name ? $contact->venue_name : 'N/A' }}</i></p>
    <p>Event Startdate: <i>{{ $contact->event_startdate ? $contact->event_startdate : 'N/A' }}</i></p>
    <p>Event Finishdate: <i>{{ $contact->event_finishdate ? $contact->event_finishdate : 'N/A' }}</i></p>
    <p>Attach: <i>{!! $contact->attach ? '<a href="'.route('quote.download', [$contact->id]).'"> Download </a>' : 'N/A' !!}</i></p>
    <p>Services:
    <ul>
    @php
    if($contact->services){
    $services = explode(',', $contact->services);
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
    if($contact->receive){
    $receives = explode(',', $contact->receive);
		 foreach($receives as $receive):
		 	echo '<li> - ' . \Botble\Quickquote\Models\Receive::find($receive)->name .'</li>';
		 endforeach;

	}
    @endphp
    </ul></p>
    <p>{{ trans('plugins/contact::contact.tables.content') }}:</p>
    <pre class="message-content">{{ $contact->note ? $contact->note : '...' }}</pre>
    <p>Current Url: {{ $contact->current_url }}</p>
@endif
