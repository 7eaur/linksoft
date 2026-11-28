<!-- Why choose us section start -->
<?php if(isset($light_why_chose_us)): ?>
    <section class="why-choose-us-section">
        <div class="container">
            <div class="row g-4 g-sm-5 align-items-center">
                <div class="col-lg-4" data-aos="fade-up" data-aos-duration="500">
                    <div class="img-box">
                        <img src="<?php echo e(getFile($light_why_chose_us['single']['media']->image->driver,  $light_why_chose_us['single']['media']->image->path)); ?>"
                             alt="why-choose-img">
                    </div>
                </div>
                <div class="col-lg-8" data-aos="fade-up" data-aos-duration="500">
                    <div class="text-box">
                        <h2><?php echo e($light_why_chose_us['single']['title'] ?? ' '); ?></h2>
                        <p><?php echo e($light_why_chose_us['single']['sub_title'] ?? ' '); ?></p>
                        <a href="<?php echo e($light_why_chose_us['single']['media']->button_link); ?>" class="cmn-btn mt-10"><?php echo e($light_why_chose_us['single']['button'] ?? ' '); ?><i class="fa-regular fa-arrow-right-long"></i></a>
                        <div class="mt-30">
                            <div class="row g-4">
                                <?php $__currentLoopData = $light_why_chose_us['multiple']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-md-6">
                                        <div class="cmn-box">
                                            <h5><?php echo e($item['title']); ?></h5>
                                            <p class="mb-0"><?php echo e($item['description']); ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Why choose us section end -->
<?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/themes/light/sections/light_why_chose_us.blade.php ENDPATH**/ ?>