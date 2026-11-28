<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">


    <link href="<?php echo e(getFile($basicControl->favicon_driver, $basicControl->favicon)); ?>" rel="icon">
    <title><?php echo app('translator')->get(basicControl()->site_title); ?> | <?php if(isset($pageSeo['page_title'])): ?>
            <?php echo app('translator')->get($pageSeo['page_title']); ?>
        <?php else: ?>
            <?php echo $__env->yieldContent('title'); ?>
        <?php endif; ?>
    </title>
    <?php echo $__env->make('seo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/all.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/fontawesome.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/bootstrap.min.css')); ?>">
    <?php echo $__env->yieldPushContent('css-lib'); ?>
    <?php echo $__env->yieldPushContent('style'); ?>
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/owl.carousel.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/owl.theme.default.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/swiper-bundle.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/select2.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/aos.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/intlTelInput.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/ion.rangeSlider.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/jquery-ui.structure.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/jquery-ui.theme.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/meanmenu.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/nice-select.css')); ?>">

    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/style.css')); ?>">



</head>

<body>
<div class="">

    <?php echo $__env->make(template() . 'partials.nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->yieldContent('content'); ?>
    <?php echo $__env->make(template().'sections.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</div>

<script src="<?php echo e(asset(template(true) . '/js/jquery-3.7.1.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/global/js/axios.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/global/js/notiflix-aio-3.2.6.min.js')); ?>"></script>
<?php echo $__env->make(template() . 'partials.script', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->yieldPushContent('extra_scripts'); ?>

<?php echo $__env->yieldContent('scripts'); ?>
<?php echo $__env->make(template() . 'partials.flash-message', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('plugins', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make(template().'partials.cookie', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

</body>

</html>
<?php /**PATH D:\server\htdocs\gamers-arena\project\resources\views/themes/dark/layouts/app.blade.php ENDPATH**/ ?>