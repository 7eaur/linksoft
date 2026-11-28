<?php $__env->startSection('title','Instruction Page'); ?>
<?php $__env->startSection('content'); ?>
    <section class="error pt_120 pb_120 <?php echo e(getTheme() == 'dark' ? 'bg-dark' : 'bg-light'); ?>" >
        <div class="container">
            <div class="error-container w-100 d-flex justify-content-center text-center">
                <div class="error-container-inner">
                    <?php if(!auth()->guard('admin')->check()): ?>
                        <div class="error-image">
                            <img class="errorImageMain" src="<?php echo e(getTheme() == 'dark' ? asset('assets/global/img/oc-error-light.svg') :asset('assets/global/img/oc-error.svg')); ?>" alt="error">
                        </div>
                    <?php elseif(auth()->guard('admin')->check()): ?>
                        <div class="">
                            <img src="<?php echo e(asset('assets/admin/img/content-add-instruction.png')); ?>" alt="error">
                        </div>
                    <?php endif; ?>
                    <div class="error-content mt_40">
                        <h3><?php echo app('translator')->get('Coming Soon Content in'); ?> ` <?php echo e(config('languages.langCode')[app()->currentLocale()]); ?>

                            `</h3>
                        <p class="mt-2"><?php echo app('translator')->get('If there is no content available in'); ?> <span class="text-gradient">`<?php echo e(config('languages.langCode')[app()->currentLocale()]); ?>`</span>, <?php echo app('translator')->get('our administrators are working diligently to set up relevant content for our'); ?>
                            ` <?php echo e(config('languages.langCode')[app()->currentLocale()]); ?>

                            `</span> <?php echo app('translator')->get('audience. We appreciate your patience as we strive to provide valuable information in your preferred language.'); ?>
                        </p>
                    </div>
                    <?php if(auth()->guard('admin')->check()): ?>
                        <div class="error-button mt-5">
                            <a href="<?php echo e(route('admin.page.index', basicControl()->theme)); ?>" class="btn-1"><i
                                    class="fa-light fa-tools mr_5 fs_18"></i> <?php echo app('translator')->get('Go To Settings'); ?><span></span></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(template().'layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\server\htdocs\gamers-arena\project\resources\views/instruction-page.blade.php ENDPATH**/ ?>