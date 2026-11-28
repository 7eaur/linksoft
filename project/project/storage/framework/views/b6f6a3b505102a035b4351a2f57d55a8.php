<!-- Flash deal section start -->
<?php if(isset($light_campaign)): ?>
    <section class="flash-deal-section">
        <div class="container">
            <div class="row g-4 g-xl-5 align-items-center justify-content-between">
                <div class="col-lg-4">
                    <div class="left-side" data-aos="fade-up" data-aos-duration="500">
                        <h3 class="text-center"><?php echo e($light_campaign['single']['heading'] ?? ''); ?></h3>
                        <div class="countdown mt-20"></div>
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const endDate = "<?php echo e($light_campaign['campaign']->end_date ?? ''); ?>";
                                if (endDate) {
                                    if ($('.countdown').length) {
                                        $('.countdown').countdown(endDate, function (event) {
                                            $(this).html(event.strftime(
                                                '<div class="single-countdown"><h5>%D</h5><span>Days</span></div>' +
                                                '<div class="single-countdown"><h5>%H</h5><span>Hours</span></div>' +
                                                '<div class="single-countdown"><h5>%M</h5><span>Minutes</span></div>' +
                                                '<div class="single-countdown"><h5>%S</h5><span>Seconds</span></div>'
                                            ));
                                        });
                                    }
                                } else {
                                    console.error('End date is not defined or invalid.');
                                }
                            });
                        </script>
                        <div class="flash-product-box mt-20" data-aos="fade-up" data-aos-duration="700">
                            <a href="<?php echo e($light_campaign['trendingFirstItem']['topUp']['top_up_detail_route'] ?? '#'); ?>"
                               class="img-box">
                                <img src="<?php echo e($light_campaign['trendingFirstItem']['topUp']['preview_image']); ?>" alt="">
                            </a>
                            <?php if(isset($light_campaign['trendingFirstItem'])): ?>
                                <div class="text-box mt-30">
                                    <a href="<?php echo e($light_campaign['trendingFirstItem']['topUp']['top_up_detail_route'] ?? '#'); ?>"
                                       class="title"><?php echo e($light_campaign['trendingFirstItem']['name']); ?></a>
                                    <div class="mt-10 d-flex justify-content-between align-items-center gap-2">
                                        <div>
                                            <div
                                                class="promo-price"><?php echo e(userCurrencyPosition(showActualPrice($light_campaign['trendingFirstItem']))); ?></div>
                                            <div
                                                class="original-price line-through"><?php echo e(userCurrencyPosition($light_campaign['trendingFirstItem']->price)); ?></div>
                                        </div>
                                        <a href="<?php echo e($light_campaign['trendingFirstItem']['topUp']['top_up_detail_route'] ?? '#'); ?>"
                                           class="cart-btn-sm">
                                            <i class="fa-regular fa-cart-shopping"></i>
                                        </a>
                                    </div>
                                    <div class="discount"><?php echo app('translator')->get('Save'); ?>
                                        : <?php echo e(($light_campaign['trendingFirstItem']['discount_type'] == 'percentage') ? '-'.$light_campaign['trendingFirstItem']['discount'].'%' : userCurrencyPosition($light_campaign['trendingFirstItem']['discount'])); ?></div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8" data-aos="fade-up" data-aos-duration="700">
                    <div class="text-center text-md-start">
                        <h3><?php echo e($light_campaign['single']['title'] ?? ''); ?></h3>
                        <p><?php echo e($light_campaign['single']['sub_title'] ?? ''); ?></p>
                    </div>

                    <div class="owl-carousel owl-theme flash-sale-carousel mt-30">
                        <?php if(!empty($light_campaign['trendingTopUpServices'])): ?>
                            <?php $__currentLoopData = $light_campaign['trendingTopUpServices']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <div class="item">
                                    <a href="<?php echo e($item->topUp->top_up_detail_route ?? '#'); ?>" class="product-box">
                                        <div class="img-box">
                                            <img src="<?php echo e(optional($item->topUp)->preview_image); ?>"
                                                 alt="<?php echo e($item->name); ?>"/>
                                        </div>
                                        <div class="text-box">
                                            <div class="top-info">
                                                <div class="title">
                                                    <?php echo e($item->name); ?>

                                                </div>
                                            </div>
                                            <div class="bottom-info">
                                                <div class="price">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div
                                                            class="promo-price"><?php echo e(userCurrencyPosition(showActualPrice($item))); ?></div>
                                                        <div
                                                            class="original-price line-through"><?php echo e(userCurrencyPosition($item->price)); ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="discount"><?php echo e(($item['discount_type'] == 'percentage') ? '-'.$item['discount'].'%' : userCurrencyPosition($item['discount'])); ?></div>
                                    </a>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                        <?php if(!empty($light_campaign['trendingCardServices'])): ?>
                            <?php $__currentLoopData = $light_campaign['trendingCardServices']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <div class="item">
                                    <a href="<?php echo e($item->card->card_detail_route ?? '#'); ?>" class="product-box">
                                        <div class="img-box">
                                            <img src="<?php echo e(optional($item->card)->preview_image); ?>"
                                                 alt="<?php echo e($item->name); ?>"/>
                                        </div>
                                        <div class="text-box">
                                            <div class="top-info">
                                                <div class="title">
                                                    <?php echo e($item->name); ?>

                                                </div>
                                            </div>
                                            <div class="bottom-info">
                                                <div class="price">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div
                                                            class="promo-price"><?php echo e(userCurrencyPosition(showActualPrice($item))); ?></div>
                                                        <div
                                                            class="original-price line-through"><?php echo e(userCurrencyPosition($item->price)); ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="discount"><?php echo e(($item['discount_type'] == 'percentage') ? '-'.$item['discount'].'%' : userCurrencyPosition($item['discount'])); ?></div>
                                    </a>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Flash deal section end -->
<?php /**PATH D:\server\htdocs\gamers-arena\project\resources\views/themes/light/sections/light_campaign.blade.php ENDPATH**/ ?>