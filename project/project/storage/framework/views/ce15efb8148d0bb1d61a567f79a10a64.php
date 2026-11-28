<!-- Hero section start -->
<?php if(isset($light_hero)): ?>
    <div class="hero-section">
        <div class="swiper hero-swiper" data-aos="fade-up" data-aos-duration="500">
            <div class="swiper-wrapper">
                <?php $__currentLoopData = $light_hero['multiple']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="swiper-slide">
                        <div class="slider-box">
                            <div class="img-box">
                                <img class="img-1"
                                     src="<?php echo e(getFile(@$item['media']->image->driver, @$item['media']->image->path)); ?>"
                                     alt="<?php echo app('translator')->get('hero image one'); ?>">
                                <img class="img-2"
                                     src="<?php echo e(getFile(@$item['media']->image_two->driver, @$item['media']->image_two->path)); ?>"
                                     alt="<?php echo app('translator')->get('hero image two'); ?>">
                                <div class="img-inner">
                                    <img class="main-img"
                                         src="<?php echo e(getFile(@$item['media']->image_three->driver, @$item['media']->image_three->path)); ?>"
                                         alt="<?php echo app('translator')->get('hero image three'); ?>">
                                </div>
                            </div>
                            <div class="text-box">
                                <div class="text-box-inner">
                                    <div class="section-subtitle">
                                        <?php echo app('translator')->get($item['title'] ?? ' '); ?>
                                    </div>
                                    <h1 class="title"><?php echo e($item['sub_title'] ?? ' '); ?></h1>
                                    <p class="description"><?php echo e($item['description'] ?? ' '); ?></p>
                                    <a href="<?php echo e($item['media']->button_link); ?>" class="cmn-btn mt-20"><?php echo e($item['button']); ?><i
                                            class="fa-regular fa-arrow-right-long"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="swiper-pagination"></div>
            <div class="autoplay-progress">
                <svg viewBox="0 0 48 48">
                    <circle cx="24" cy="24" r="20"></circle>
                </svg>
                <span></span>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php /**PATH D:\server\htdocs\gamers-arena\project\resources\views/themes/light/sections/light_hero.blade.php ENDPATH**/ ?>