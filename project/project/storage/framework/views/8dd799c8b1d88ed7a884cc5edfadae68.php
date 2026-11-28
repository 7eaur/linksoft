<!-- Testimonial section start -->
<?php if(isset($light_testimonial)): ?>
    <section class="testimonial-section">
        <div class="container">
            <div class="row g-4 g-xxl-5 align-items-center justify-content-between">
                <div class="col-lg-6" data-aos="fade-up" data-aos-duration="900">
                    <div class="img-box"><img src="<?php echo e(getFile($light_testimonial['single']['media']->image->driver, $light_testimonial['single']['media']->image->path)); ?>" alt="<?php echo app('translator')->get('Testimonial Image'); ?>"></div>
                </div>
                <div class="col-lg-6">
                    <div class="right-side">
                        <div class="text-center text-md-start">
                            <h2 class="section-title" data-aos="fade-up" data-aos-duration="700"> <?php echo app('translator')->get($light_testimonial['single']['title'] ?? ' '); ?></h2>
                            <p class="mt-10 mb-10 cmn-para-text" data-aos="fade-up" data-aos-duration="900"><?php echo app('translator')->get($light_testimonial['single']['sub_title'] ?? ' '); ?></p>
                        </div>
                        <div class="owl-carousel owl-theme testimonial-carousel">
                            <?php $__currentLoopData = $light_testimonial['multiple']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="item" data-aos="fade-up" data-aos-duration="500">
                                    <div class="testimonial-box">
                                        <div class="reviews">
                                            <div>
                                                <?php echo displayStarRatingSection($item['rating'] ?? 0); ?>

                                            </div>
                                        </div>

                                        <div class="quote-area">
                                            <p><?php echo e($item['review'] ?? ''); ?></p>
                                        </div>
                                        <div class="profile-box">
                                            <div class="profile-thumbs">
                                                <img src="<?php echo e(getFile($item['media']->image->driver, $item['media']->image->path)); ?>" alt="<?php echo e($item['name'] ?? ' '); ?>" />
                                            </div>
                                            <div class="profile-title">
                                                <h6 class="mb-0"><?php echo app('translator')->get($item['name'] ?? ' '); ?></h6>
                                                <p class="mb-0"><?php echo app('translator')->get($item['location'] ?? ' '); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Testimonial section end -->
<?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/themes/light/sections/light_testimonial.blade.php ENDPATH**/ ?>