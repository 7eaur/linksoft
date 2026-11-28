<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="<?php echo e(getFile($basicControl->favicon_driver, $basicControl->favicon)); ?>" rel="icon">
    <title><?php echo app('translator')->get(basicControl()->site_title); ?> | <?php if(isset($pageSeo['page_title'])): ?>
            <?php echo app('translator')->get($pageSeo['page_title']); ?>
        <?php else: ?>
            <?php echo $__env->yieldContent('title'); ?>
        <?php endif; ?>
    </title>

    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/all.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/fontawesome.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/bootstrap.min.css')); ?>">
    <?php echo $__env->yieldPushContent('css-lib'); ?>
    <?php echo $__env->yieldPushContent('style'); ?>
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/owl.carousel.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/owl.theme.default.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/swiper-bundle.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/select2.min.css')); ?>">>
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/aos.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/slick-theme.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/intlTelInput.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/ion.rangeSlider.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/jquery-ui.structure.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/jquery-ui.theme.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/meanmenu.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/nice-select.css')); ?>">

    <link rel="stylesheet" href="<?php echo e(asset(template(true) . 'css/style.css')); ?>">

    <script src="<?php echo e(asset(template(true) . '/js/jquery-3.7.1.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/global/js/axios.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/global/js/notiflix-aio-3.2.6.min.js')); ?>"></script>

</head>

<body>
<div class="">


    <?php echo $__env->yieldContent('content'); ?>

</div>


<?php echo $__env->make(template()  . 'partials.script', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<script>

</script>
</body>

</html>
<?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/themes/dark/layouts/error.blade.php ENDPATH**/ ?>