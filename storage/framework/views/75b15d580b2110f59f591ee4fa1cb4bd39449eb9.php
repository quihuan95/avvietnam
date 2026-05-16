<?php
use Botble\Quickquote\Models\Services;
use Botble\Quickquote\Models\Receive;
?>
<style>
	#av-category{
		height: auto;
	}
	.description{
		display: block;
	}
    .help-block.error-help-block{
        color: #ed4d49 !important;
    }
    .error{
        color: #ed4d49 !important;
    }
	#quickquote-form ul{
		padding-left: 0px;
	}
	#quickquote-form ul li{
		list-style-type: none;
		/* padding: 5px 0px; */
	}
	.btn-warning{
		background: #efc40d !important;
		color: #000;
	}
	.btn-warning:hover{
		color: #000;
	}

	/* Customize the label (the container) */
.container-checkbox {
  display: block;
  position: relative;
  padding-left: 35px;
  margin-bottom: 12px;
  cursor: pointer;
  font-size: 16px;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}

.container-checkbox .checkmark:after {

}

/* Hide the browser's default checkbox */
.container-checkbox input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
  height: 0;
  width: 0;
}

/* Create a custom checkbox */
.checkmark {
  position: absolute;
  top: 3px;
  left: 0;
  height: 16px;
  width: 16px;
  background-color: #eee;
}

/* On mouse-over, add a grey background color */
.container-checkbox:hover input ~ .checkmark {
  background-color: #ccc;
}

/* When the checkbox is checked, add a blue background */
.container-checkbox input:checked ~ .checkmark {
  background-color: #efc40d;
  color: #000;
}

/* Create the checkmark/indicator (hidden when not checked) */
.checkmark:after {
  content: "";
  position: absolute;
  display: none;
}

/* Show the checkmark when checked */
.container-checkbox input:checked ~ .checkmark:after {
  display: block;
}

/* Style the checkmark/indicator */
.container-checkbox .checkmark:after {
  left: 6px;
  top: 2px;
  width: 5px;
  height: 10px;
  border: solid white;
  border-width: 0 3px 3px 0;
  -webkit-transform: rotate(45deg);
  -ms-transform: rotate(45deg);
  transform: rotate(45deg);
}
</style>
    <?php if($message = Session::get('success')): ?>
<div class="alert alert-success alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
        <strong><?php echo e($message); ?></strong>
</div>
<?php endif; ?>


<p>WhatsApp/viber/zalo/wechat/ +84 939 311 911</p>
<?php if($message = Session::get('warning')): ?>
<div class="alert alert-warning alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong><?php echo e($message); ?></strong>
</div>
<?php endif; ?>


<?php if($message = Session::get('info')): ?>
<div class="alert alert-info alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong><?php echo e($message); ?></strong>
</div>
<?php endif; ?>


<form id="quickquote-form" action="/load/api/save-quick-quote" method="POST" enctype="multipart/form-data">
	 <?php echo csrf_field(); ?>

	<div class="row">
		<div class="col-md-4">
			<div class="form-group">
			<label for="">First Name*</label>
			<input type="text" class="form-control" name="first_name" placeholder="" value="<?php echo e(old('first_name')); ?>">
            <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="error"><?php echo e($message); ?></div>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-group">
			<label for="text">Last Name</label>
			<input type="text" class="form-control" name="last_name" placeholder="" value="<?php echo e(old('last_name')); ?>">
            <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="error"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-group">
			<label for="">Email*</label>
			<input type="text" class="form-control" name="email" placeholder="" value="<?php echo e(old('email')); ?>">
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="error"><?php echo e($message); ?></div>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
			</div>
		</div>
	</div><!-- .row -->
	<div class="row">
		<div class="col-md-6">
			<div class="form-group">
			<label for="">Company Name</label>
			<input type="text" class="form-control" name="company" placeholder="" value="<?php echo e(old('company')); ?>">
			</div>
		</div>
		<div class="col-md-6">
			<div class="form-group">
			<label for="">Phone Number*</label>
			<input type="text" class="form-control" name="phone" placeholder="" value="<?php echo e(old('phone')); ?>">
            <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
             <div class="error"><?php echo e($message); ?></div>
             <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
			</div>
		</div>
	</div><!-- .row -->
	<div class="row">
		<div class="col-md-6">
			<div class="form-group">
			<label for="">Event Location</label>
			<input type="text" class="form-control" name="event_location" placeholder="" value="<?php echo e(old('event_location')); ?>">
			</div>
		</div>
		<div class="col-md-6">
			<div class="form-group">
			<label for="">Venue Name</label>
			<input type="text" class="form-control"  name="venue_name" placeholder="" value="<?php echo e(old('venue_name')); ?>">
			</div>
		</div>
	</div><!-- .row -->
	<div class="row">
		<div class="col-md-6">
			<div class="form-group">
			<label for="">Event Start Date</label>
			<input type="text" class="form-control" name="event_startdate" placeholder="" value="<?php echo e(old('event_startdate')); ?>">
			</div>
		</div>
		<div class="col-md-6">
			<div class="form-group">
			<label for="">Event Finish Date</label>
			<input type="text" class="form-control" name="event_finishdate" placeholder="" value="<?php echo e(old('event_finishdate')); ?>">
			</div>
		</div>
	</div><!-- .row -->
	<div class="row">
		<div class="col-md-12">
		<div class="form-group">
			<label for="">Which products or services do wish to enquire about?</label>
            <?php $__errorArgs = ['services'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="error"><?php echo e($message); ?></div>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
			<?php
			$services = Services::all();
			$receives = Receive::all();

			?>
			<ul id="services">
                <li class="container-checkbox"><input type="checkbox" name="services[]"></li>
				<?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<li>
				<!--<input type="checkbox" name="services[]" value="<?php echo e($service->id); ?>">-->				<label class="container-checkbox"> <?php echo e($service->name); ?>

  <input type="checkbox" name="services[]" value="<?php echo e($service->id); ?>" <?php if(in_array($service->id, old('services', []))): ?> checked <?php endif; ?>>
  <span class="checkmark"></span>
</label>

				</li>

				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

			</ul>

		</div>


		</div>
	</div><!-- .row -->
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
				<label for="">File upload if you have one.</label>
				<span class="description">Accepted file types: jpg, jpeg, png, pdf, psd, ai, indd, eps.</span>
				<input type="file" class="form-control" name="attach" value="Choose Files" placeholder="" multiple>
			</div>

			<div class="form-group">
				<label for="">Tell us more about the event:</label>
				<textarea name="note" class="form-control" value="<?php echo e(old('note')); ?>"></textarea>
			</div>

			<div class="form-group">
				<label for="">
I would like to receive exclusive news, event trends and insights. </label>
			<span class="description">What best describes your company or industry ?</span>
            <?php $__errorArgs = ['receive'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="error"><?php echo e($message); ?></div>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

				<ul id="receive">
                <li class="container-checkbox"><input type="checkbox" name="receive[]"></li>
				<?php $__currentLoopData = $receives; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $receive): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

				<li>

				<!--<input type="checkbox" name="receive[]" value="<?php echo e($receive->id); ?>"> <?php echo e($receive->name); ?>-->
				<label class="container-checkbox"> <?php echo e($receive->name); ?>

  <input type="checkbox" name="receive[]" value="<?php echo e($receive->id); ?>" <?php if(in_array($receive->id, old('receive', []))): ?> checked <?php endif; ?>>
  <span class="checkmark"></span>
  				</label>
				</li>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

			</ul>
			</div>

			<div class="form-group">
				<span>Audio Visual needs the contact information you provide to us to contact you about our products and services. You may unsubscribe from these communications at any time. For information on how to unsubscribe, as well as our privacy practices and commitment to protecting your privacy, please review our Privacy Policy.</span>
			</div>
			<div class="form-group">
				<input id="quickquote-button" style="width: 150px;padding: 8px;font-size: 1.3em;" type="submit" class="btn btn-warning" name="" placeholder="" value="Submit">
			</div>
		</div>
	</div><!-- .row -->
    <input type="hidden" name="current_url" value="<?php echo e(url()->current()); ?>" />
</form>

<script type="text/javascript" src="/vendor/jsvalidation/js/jsvalidation.js"></script>
<?php echo JsValidator::formRequest('Botble\Quickquote\Http\Requests\QuickquoteRequest', '#quickquote-form');; ?>


<script>

$(document).ready(function () {

    $("#quickquote-form").submit(function (e) {

        $("#quickquote-button").attr("disabled", true);
        $("#quickquote-button").val("Sending...");
        setTimeout(() => {
            $("#quickquote-button").attr("disabled", false);
               $("#quickquote-button").val("Submit");
        }, 5000);
        return true;

    });
});


</script>
<!--<script>

	 	$.ajaxSetup({
		   headers: {
		   		'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    		}
		});



	$(document).ready(function() {
	   var registration_form =  $("#quickquote-form");
	      registration_form.appForm({
	  			isModal: false,
	  			beforeAjaxSubmit: function(){
		  			run_waitMe(registration_form, 1, 'bounce');
	  			},
				onSubmit: function(result) {

            	},
            	onAjaxSuccess: function(result){
	            	console.log('onAjaxSuccess',result);
	            	if(result.success){

				 $("body").waitMe('hide');
				 //return false;


	            	}
            	},
            	onSuccess: function(result) {

	            	console.log('onSuccess',result);
				},
				onError: function(response) {
					console.log(response);
				},
			});

			});

			var waitme = 'Please wait';
function run_waitMe(el, num, effect){
		text = waitme + '...';
		fontSize = '';
		switch (num) {
			case 1:
			maxSize = '';
			textPos = 'vertical';
			break;
			case 2:
			text = '';
			maxSize = 30;
			textPos = 'vertical';
			break;
			case 3:
			maxSize = 30;
			textPos = 'horizontal';
			fontSize = '18px';
			break;
		}
		el.waitMe({
			effect: effect,
			text: text,
			bg: 'rgba(255,255,255,0.7)',
			color: '#000',
			maxSize: maxSize,
			waitTime: -1,
			source: 'img.svg',
			textPos: textPos,
			fontSize: fontSize,
			onClose: function(el) {}
		});
	}
</script>-->
<?php /**PATH /www/wwwroot/avvietnam.com/platform/plugins/quickquote/resources/views//form.blade.php ENDPATH**/ ?>