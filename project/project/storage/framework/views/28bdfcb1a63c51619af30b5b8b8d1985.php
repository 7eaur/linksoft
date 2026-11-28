<!-- Trending game section start -->
<?php if(isset($light_top_up)): ?>
    <section class="trending-game-section">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-30">
                <div data-aos="fade-up" data-aos-duration="500">
                    <h2><?php echo e($light_top_up['single']['title'] ?? ' '); ?></h2>
                    <p class="mb-0"><?php echo e($light_top_up['single']['sub_title'] ?? ' '); ?></p>
                </div>
                <a class="view-all-btn" href="<?php echo e($light_top_up['single']['media']->button_link ?? '#'); ?>" data-aos="fade-up" data-aos-duration="600"><?php echo app('translator')->get($light_top_up['single']['button'] ?? ' '); ?> <span><i
                            class="fa-regular fa-angle-right"></i></span></a>
            </div>
            <div class="row">
                <?php $__currentLoopData = $light_top_up['trendingItems']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-xl-2 col-lg-3 col-md-4" data-aos="fade-up" data-aos-duration="500">
                        <a href="<?php echo e($item->top_up_detail_route); ?>" class="product-box">
                            <div class="img-box">
                                <img src="<?php echo e($item->preview_image); ?>" alt="<?php echo e($item->name ?? ' '); ?>" />
                            </div>
                            <div class="text-box">
                                <div class="top-info">
                                    <div class="title">
                                        <?php echo e($item->name ?? ' '); ?>

                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Trending game section end -->
<?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/themes/light/sections/light_top_up.blade.php ENDPATH**/ ?>