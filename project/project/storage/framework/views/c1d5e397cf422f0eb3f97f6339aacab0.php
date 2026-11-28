<?php
    $footer = footerData();
?>

<?php if(isset($footer)): ?>
    <section class="footer-section">
        <div class="newsletter-section " data-aos="fade-up" data-aos-duration="500">
            <div class="container">
                <div class="newsletter-section-inner">
                    <div class="row align-items-center g-4 g-sm-5">
                        <div class="col-lg-6 col-md-5" >
                            <div class="content-area">
                                <h2 class="subscribe-normal-text"><?php echo e(@$footer['single']['newsletter_text']); ?></h2>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-7">
                            <form class="newsletter-form" action="<?php echo e(route('subscribe')); ?>" method="post">
                                <?php echo csrf_field(); ?>

                                <input type="text" class="form-control" placeholder="Enter your mail" name="email">
                                <button type="submit" class="subscribe-btn"><?php echo e(@$footer['single']['newsletter_button']); ?></button>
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
        </div>
        <!-- Newsletter section end -->
        <div class="container">
            <div class="row gy-4 gy-sm-5">
                <div class="col-lg-4 col-sm-6" data-aos="fade-up" data-aos-duration="500">
                    <div class="footer-widget footer-widget-1">
                        <div class="widget-logo">
                            <a href="<?php echo e(route('page', '/')); ?>"><img class="footer-logo" src="<?php echo e(getFile(basicControl()->logo_driver, basicControl()->logo)); ?>" alt="GEMOT"></a>
                        </div>
                        <p>
                            <?php echo e(@$footer['single']['message']); ?>

                        </p>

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
                        <h5 class="widget-title"><?php echo app('translator')->get('Support Link'); ?></h5>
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
                        <h5 class="widget-title"><?php echo app('translator')->get('Contact Us'); ?></h5>
                        <p class="contact-item"><i class="fa-regular fa-location-dot"></i><?php echo e(@$footer['single']['footer_location']); ?></p>
                        <p class="contact-item"><i class="fa-regular fa-envelope"></i><?php echo e(@$footer['single']['footer_email']); ?></p>
                        <p class="contact-item"><i class="fa-regular fa-phone"></i><?php echo e(@$footer['single']['footer_phone']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php /**PATH D:\server\htdocs\gamers-arena\project\resources\views/themes/dark/sections/footer.blade.php ENDPATH**/ ?>