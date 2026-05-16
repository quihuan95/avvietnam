@if ($header)
    <h2 class="group-title text-uppercase">{{ $header }}</h2>
@endif
<style>
	#av-contact #contact-form{
		float: right;
		width: 400px;
		right: 100px;
		position: relative;
	}
</style>
<section id="av-contact" class="av-container section-04">
			  	<h1 class="av-title">{{ __('CONTACT') }} <span>24/7</span></h1>
			  	<div class="av-description"><span>{{ __('des_contact1') }}</span></div>

			  	<div id="form-contact-section">

			  		<div class="row">
				  	<div class="col-md-1">&nbsp;</div>
			  		<div class="col-md-5">
			  	{!! Form::open(['id' => 'contact-form','route' => 'public.send.contact', 'method' => 'POST']) !!}
			  			<p> {{ __('Kindly let us know your AV request') }}<br/>
				  			{{ __('We commit to make your Av successful with wonderful memories') }}.
			  			</p>
			  	@if(session()->has('success_msg') || session()->has('error_msg') || isset($errors))
    @if (session()->has('success_msg'))
        <div class="alert alert-success">
            <p> Sent Contact Successfully</p>
        </div>
    @endif
    @if (session()->has('error_msg'))
        <div class="alert alert-danger">
            <p>{{ session('error_msg') }}</p>
        </div>
    @endif
    @if (isset($errors) && count($errors))
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <span>{{ $error }}</span> <br>
            @endforeach
        </div>
    @endif
@endif

			  			<div class="form-group">
			  				<input type="text" class="form-control" name="name" placeholder="{{ trans('plugins/contact::contact.form_name') }}" value="{{ old('name') }}">
			  			</div>
			  			<div class="form-group">
			  				<input type="email" class="form-control" name="email" placeholder="Email" value="{{ old('email') }}">
			  			</div>
			  			<div class="form-group">
			  				<input type="text" class="form-control" name="address" placeholder="Address">
			  			</div>
			  			<div class="form-group">
			  				<input type="text" class="form-control" name="phone" placeholder="Mobile">
			  			</div>
			  			<div class="form-group">
			  				<textarea name="content" class="form-control" placeholder="Request"></textarea>
			  			</div>

			  			<div class="form-group">
			  				<button type="submit" class="btn btn-submit pull-right">Send</button>
			  			</div>

			  			{!! Form::close() !!}
			  		</div>
			  		<div class="col-md-1 split-contact">&nbsp;</div>
			  		<div class="col-md-5">
			  			<div id="contact-info">
			  				<p>{{ __('For best communication, please directly contact') }}:</p>

			  				<p><span>Mr. Jackie Han - Event Manager:</span></p>
			  				<p>+84.98.98.98.198</p>
			  				<p>Whatapps/Viber/Zalo: +84.98.98.98.198</p>
			  				<p>Skype: VietnameEvents.com</p>
			  				<p>Wechat: <span>Jackiehan29</span></p>
			  				<p>Email: <span>info@avvietnam.com</span></p>
			  			</div>
			  		</div>

			  	</div><!-- .row -->

			  	</div>


		  	</section>
