<!-- Exclusive offer section start -->
<?php if(isset($light_exclusive_card)): ?>
    <section class="exclusive-offer-section">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-30">
                <div>
                    <h3><?php echo app('translator')->get($light_exclusive_card['single']['title'] ?? ' '); ?></h3>
                    <p class="mb-0"><?php echo e($light_exclusive_card['single']['sub_title'] ?? ' '); ?></p>
                </div>
                <a class="view-all-btn" href="<?php echo e($light_exclusive_card['single']['media']->button_link); ?>"><?php echo app('translator')->get($light_exclusive_card['single']['button']); ?><sapn><i class="fa-regular fa-angle-right"></i></sapn></a>
            </div>
            <div class="row">
                <?php $__currentLoopData = $light_exclusive_card['cards']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-xl-2 col-lg-3 col-md-4" data-aos="fade-up" data-aos-duration="500">
                        <a href="<?php echo e($item['card_detail_route'] ?? '#'); ?>" class="product-box">
                            <div class="img-box">
                                <img src="<?php echo e($item['preview_image'] ?? ' '); ?>" alt="<?php echo e(@$item['name'] ?? ' '); ?>" />
                            </div>
                            <div class="text-box">
                                <div class="top-info">
                                    <div class="title">
                                        <?php echo e(@$item['name'] ?? ' '); ?>

                                    </div>
                                </div>
                                <div class="bottom-info">
                                    <div class="price">
                                        <div class="promo-price"><?php echo e(userCurrencyPosition($item->serviceWithLowestPrice()->price - $item->serviceWithLowestPrice()->getDiscount())); ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="discount"><i class="fa-regular fa-shopping-cart pe-1"></i><?php echo e(formatNumber($item['sell_count'])); ?></div>
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Exclusive offer section enn -->
<?php /**PATH D:\server\htdocs\gamers-arena\project\resources\views/themes/light/sections/light_exclusive_card.blade.php ENDPATH**/ ?>