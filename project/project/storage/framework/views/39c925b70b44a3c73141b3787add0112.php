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
    <?php echo $__env->make('seo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <?php echo $__env->make(template() . 'partials.style', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

</head>

<body>
<div class="">
    <?php echo $__env->make(template() . 'partials.preloader', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make(template() . 'partials.nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->yieldContent('content'); ?>

    <?php echo $__env->make(template() . 'sections.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make(template() . 'partials.script', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->yieldPushContent('extra_scripts'); ?>
    <?php echo $__env->yieldContent('scripts'); ?>
    <?php echo $__env->make(template() . 'partials.flash-message', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('plugins', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make(template().'partials.cookie', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


</body>

</html>
<?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/themes/light/layouts/app.blade.php ENDPATH**/ ?>