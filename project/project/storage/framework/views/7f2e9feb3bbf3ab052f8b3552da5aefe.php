<?php $__env->startSection('title','404'); ?>
<?php $__env->startSection('content'); ?>
    <section class="error-section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-sm-6">
                    <div class="error-thum">
                        <img src="<?php echo e(asset('assets/global/img/oc-error-light.svg')); ?>" alt="...">
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="error-content">
                        <div class="error-title"><?php echo app('translator')->get('404'); ?></div>
                        <div class="error-info"><?php echo e(trans('Page not found!')); ?></div>
                        <div class="btn-area">
                            <a href="<?php echo e(url('/')); ?>" class="cmn-btn"><?php echo app('translator')->get('Back To Home'); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(template().'layouts.error', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/themes/dark/errors/404.blade.php ENDPATH**/ ?>