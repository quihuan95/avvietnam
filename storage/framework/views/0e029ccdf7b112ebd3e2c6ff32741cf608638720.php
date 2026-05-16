<ul <?php echo $options; ?>>
    <?php $__currentLoopData = $menu_nodes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <li class="<?php echo e($row->css_class); ?> <?php if($row->url == Request::url()): ?> active <?php endif; ?> <?php if($row->has_child): ?> menu-large dropdown <?php endif; ?>">
        <a href="<?php echo e($row->url); ?>" target="<?php echo e($row->target); ?>" <?php if($row->has_child): ?> class="dropdown-toggle" data-toggle="" <?php endif; ?>>
            <?php if($row->icon_font): ?><i class='<?php echo e(trim($row->icon_font)); ?>'></i> <?php endif; ?><?php echo e($row->title); ?>

         
        </a>
        <?php if($row->has_child): ?>
            <?php echo Menu::generateMenu([
                    'slug'      => $menu->slug,
                    'view'      => 'main-menu-right',
                    'options'   => ['class' => 'dropdown-menu megamenu row'],
                    'parent_id' => $row->id,
                ]); ?>

        <?php endif; ?>
    </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
<?php /**PATH /www/wwwroot/avvietnam.com/platform/themes/avstudio/partials/main-menu-right.blade.php ENDPATH**/ ?>