    <p><?php echo e(trans('plugins/contact::contact.tables.time')); ?>: <i><?php echo e($created_at); ?></i></p>
    <p><?php echo e(trans('plugins/contact::contact.tables.full_name')); ?>: <i><?php echo e($first_name); ?></i> <i><?php echo e($last_name); ?></i></p>
    <p><?php echo e(trans('plugins/contact::contact.tables.email')); ?>: <i><a href="mailto:<?php echo e($email); ?>"><?php echo e($email); ?></a></i></p>
    <p><?php echo e(trans('plugins/contact::contact.tables.phone')); ?>: <i><?php if($phone): ?> <a href="tel:<?php echo e($phone); ?>"><?php echo e($phone); ?></a> <?php else: ?> N/A <?php endif; ?></i></p>
    <p><?php echo e(trans('plugins/contact::contact.tables.address')); ?>: <i><?php echo e($company ? $company : 'N/A'); ?></i></p>
    <p>Event Location: <i><?php echo e($event_location ? $event_location : 'N/A'); ?></i></p>
    <p>Venue Name: <i><?php echo e($venue_name ? $venue_name : 'N/A'); ?></i></p>
    <p>Event Startdate: <i><?php echo e($event_startdate ? $event_startdate : 'N/A'); ?></i></p>
    <p>Event Finishdate: <i><?php echo e($event_finishdate ? $event_finishdate : 'N/A'); ?></i></p>
    <p>Attach: <i><?php echo $attach ? '<a href="'.route('quote.download', [$id]).'"> Download </a>' : 'N/A'; ?></i></p>
    <p>Services: 
    <ul>
    <?php 
    if($services){
    $services = explode(',', $services);
		 foreach($services as $service):
		 	echo '<li> - ' . \Botble\Quickquote\Models\Services::find($service)->name .'</li>';
		 endforeach;
		 
	}	 
    ?>
    </ul>
   
    
    </p>
    <p>Revevei: 
    <ul>
    <?php 
    if($receive){
    $receives = explode(',', $receive);
		 foreach($receives as $receive):
		 	echo '<li> - ' . \Botble\Quickquote\Models\Receive::find($receive)->name .'</li>';
		 endforeach;
		 
	}	 
    ?>
    </ul></p>
    <p><?php echo e(trans('plugins/contact::contact.tables.content')); ?>:</p>
    <pre class="message-content"><?php echo e($note ? $note : '...'); ?></pre>

<?php /**PATH /www/wwwroot/avvietnam.com/platform/themes/avstudio/partials/quick-quote-email-template.blade.php ENDPATH**/ ?>