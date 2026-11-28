<?php $__env->startSection('title',trans('Cards')); ?>
<?php $__env->startSection('content'); ?>
    <section class="products-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="sidebar-widget-area">
                        <h4 class="widget-title"><?php echo app('translator')->get('Categories'); ?></h4>
                        <div class="checkbox-categories-area">
                            <div class="section-inner">
                                <div class="categories-list">
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <a href="<?php echo e(route('cards', ['category' => $cat->id])); ?>" class="category-link">
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="<?php echo e($cat->icon); ?>"></i>
                                                <?php echo e($cat->name); ?>

                                            </div>
                                            <span><?php echo e($cat->active_children); ?></span>
                                        </a>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row justify-content-between align-items-center gap-2">
                        <div class="col-auto">
                            <h6><?php echo e(str_pad($cards->count(), 2, '0', STR_PAD_LEFT)); ?> <?php echo app('translator')->get('Items found'); ?></h6>
                        </div>
                        <div class="col-auto">
                            <form method="get" action="<?php echo e(route('cards')); ?>" class="cardSearch">
                                <div class="d-flex align-items-center gap-2">
                                    <span><?php echo app('translator')->get('Sort By'); ?></span>
                                    <div class="nice-select-section">
                                        <select class="nice-select right" name="filter" id="filterOption" onchange="this.form.submit()">
                                            <option value="all" data-display="All Type"><?php echo app('translator')->get('All Type'); ?></option>
                                            <option value="1" <?php echo e((request()->filter == '1') ? 'selected' : ''); ?>><?php echo app('translator')->get('Popular'); ?></option>
                                            <option value="2" <?php echo e((request()->filter == '2') ? 'selected' : ''); ?>><?php echo app('translator')->get('Latest'); ?></option>
                                            <option value="3" <?php echo e((request()->filter == '3') ? 'selected' : ''); ?>><?php echo app('translator')->get('Trending'); ?></option>
                                            <option value="4" <?php echo e((request()->filter == '4') ? 'selected' : ''); ?>><?php echo app('translator')->get('Date'); ?></option>
                                        </select>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="mt-20">
                        <div class="row g-3 g-sm-4">
                            <?php $__empty_1 = true; $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="col-md-6">
                                    <a href="<?php echo e($item->card_detail_route); ?>" class="product-box">
                                        <div class="img-box">
                                            <img src="<?php echo e($item->preview_image); ?>" alt="<?php echo e($item->name ?? ' '); ?>" />
                                        </div>
                                        <div class="text-box">
                                            <div class="top-info">
                                                <div class="review">
                                                    <div class="reviews d-flex align-items-center gap-2">
                                                        <div>
                                                            <?php echo displayStarRating(@$item->avg_rating); ?>

                                                        </div>
                                                        <span><?php echo e($item->total_review); ?>(<?php echo app('translator')->get('reviews'); ?>)</span>
                                                    </div>
                                                </div>
                                                <div class="title mt-10">
                                                    <?php echo e($item->name ?? ' '); ?>

                                                </div>
                                                <p class="name mt-1"><?php echo e($item->region); ?></p>
                                            </div>
                                            <div class="bottom-info">
                                                <div class="price">
                                                    </div>
                                                <div class="promo-price">
                                                    <div>
                                                        <?php echo app('translator')->get('Starting-'); ?> <span class="number"><?php echo e(userCurrencyPosition($item->serviceWithLowestPrice()->price)); ?></span>
                                                    </div>
                                                    <div class="sell">
                                                        <i class="fa-regular fa-shopping-cart pe-1"></i><?php echo e(formatNumber($item->sell_count)); ?>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <?php echo $__env->make('empty', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            <?php endif; ?>
                            <?php echo e($cards->appends(request()->query())->links(template().'partials.pagination')); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('style'); ?>
    <style>
        .promo-price{
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make(template() . 'layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/themes/dark/frontend/card/index.blade.php ENDPATH**/ ?>