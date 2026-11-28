<?php $__env->startSection('title',trans('Home')); ?>
<?php $__env->startSection('content'); ?>
    <?php echo $sectionsData; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make(template() . 'layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\server\htdocs\gamers-arena\project\resources\views/themes/dark/page.blade.php ENDPATH**/ ?>