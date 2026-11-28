<!-- Footer Section start -->
<?php
    $footer = footerData();
?>
<?php if(isset($footer)): ?>
    <section class="footer-section">
        <div class="container">
            <div class="row gy-4 g-sm-5">
                <div class="col-lg-4 col-sm-6" data-aos="fade-up" data-aos-duration="500">
                    <div class="footer-widget footer-widget-1">
                        <div class="widget-logo">
                            <a href="<?php echo e(route('page', '/')); ?>"><img class="footer-logo" src="<?php echo e(getFile(basicControl()->logo_driver, basicControl()->logo)); ?>" alt="<?php echo e(basicControl()->site_title); ?>"></a>
                        </div>
                        <p><?php echo e($footer['single']['message']); ?></p>
                        <ul class="social-box mt-30">
                            <?php $__currentLoopData = $footer['multiple']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><a href="<?php echo e(@$item['media']->my_link); ?>" aria-label="<?php echo e(@$item['name']); ?>"><i
                                            class="<?php echo e(@$item['media']->icon); ?>"></i></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6" data-aos="fade-up" data-aos-duration="700">
                    <div class="footer-widget">
                        <h5 class="widget-title"><?php echo app('translator')->get('Useful Link'); ?></h5>
                        <ul>
                            <?php if(getFooterMenuData('useful_link') != null): ?>
                                <?php $__currentLoopData = getFooterMenuData('useful_link'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php echo $list; ?>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 pt-sm-0 pt-3 ps-lg-5" data-aos="fade-up" data-aos-duration="900">
                    <div class="footer-widget">
                        <h5 class="widget-title"><?php echo app('translator')->get('Company Policy'); ?></h5>
                        <ul>
                            <?php if(getFooterMenuData('support_link') != null): ?>
                                <?php $__currentLoopData = getFooterMenuData('support_link'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php echo $list; ?>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 pt-sm-0 pt-3" data-aos="fade-up" data-aos-duration="1100">
                    <div class="footer-widget">
                        <h5 class="widget-title"><?php echo e($footer['single']['newsletter_text']); ?></h5>
                        <p><?php echo app('translator')->get('Subscribe To Our Mailing List And Stay Up To Date'); ?></p>
                        <form class="newsletter-form" action="<?php echo e(route('subscribe')); ?>" method="post">
                            <?php echo csrf_field(); ?>

                            <input type="text" class="form-control" placeholder="Your email" name="email">
                            <button type="submit" class="subscribe-btn"><i
                                    class="fa-regular fa-paper-plane"></i></button>
                        </form>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="text-danger"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer Section end -->

    <!-- Copyright section start -->
    <div class="copyright-section">
        <div class="container">
            <div class="copyright-inner">
                <div class="row gy-4 align-items-center">
                    <div class="col-sm-6">
                        <p class="mb-0 text-center text-sm-start"><?php echo e($footer['single']['copyright_text_one'] ?? ' '); ?> <a class="highlight" href="<?php echo e(route('page', '/')); ?>"><?php echo e(basicControl()->site_title); ?></a> <?php echo e($footer['single']['copyright_text_two'] ?? ' '); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright section end -->
<?php endif; ?>

<?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/themes/light/sections/footer.blade.php ENDPATH**/ ?>