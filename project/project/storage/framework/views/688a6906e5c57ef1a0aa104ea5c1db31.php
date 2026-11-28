<?php $__env->startSection('title',trans('Cards')); ?>
<?php $__env->startSection('content'); ?>
    <section class="products-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-3 col-lg-4">
                    <div class="d-none d-lg-block">
                        <div class="sidebar-widget-area">
                            <h5 class="widget-title"><?php echo app('translator')->get('Search'); ?></h5>
                            <form method="get" action="<?php echo e(route('cards')); ?>">
                                <div class="search-box">
                                    <input type="text" class="form-control" placeholder="Search here..." name="search">
                                    <button type="submit" class="search-btn"><i class="far fa-search"></i></button>
                                </div>
                            </form>
                        </div>
                        <div class="sidebar-widget-area">
                            <h5 class="widget-title"><?php echo app('translator')->get('Categories'); ?></h5>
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
                </div>
                <div class="col-xl-9 col-lg-8">
                    <div class="mobile-filter-bar d-lg-none">
                        <button class="cmn-btn mb-10" type="button" data-bs-toggle="offcanvas"
                                data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
                            <i class="fa-regular fa-filter-list"></i>
                            Filters
                        </button>
                    </div>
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
                        <div class="row g-4">
                            <?php $__empty_1 = true; $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="col-xl-3 col-md-4 col-6">
                                    <a href="<?php echo e($item->card_detail_route); ?>" class="product-box">
                                        <div class="img-box">
                                            <img src="<?php echo e($item->preview_image); ?>" alt="<?php echo e($item->name ?? ' '); ?>" />
                                        </div>
                                        <div class="text-box">
                                            <div class="top-info">
                                                <div class="region mb-1"><i class="fa-regular fa-globe-americas"></i><?php echo e($item->region ?? ' '); ?></div>
                                                <div class="title">
                                                    <?php echo e($item->name); ?>

                                                </div>
                                            </div>
                                            <div class="bottom-info">
                                                <div class="price">
                                                    <div class="promo-price"><?php echo app('translator')->get('Starting'); ?>-
                                                        <span class="number">
                                                            <?php echo e(userCurrencyPosition($item->serviceWithLowestPrice()->price)); ?>

                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="emptyNotFound">
                                    <div class="image">
                                        <div class="text-center">
                                            <img class="no_image_size" src="<?php echo e(asset('assets/global/img/oc-error.svg')); ?>">
                                            <p class="text-center"><?php echo app('translator')->get('Card List is empty here!.'); ?><i class="fa-regular fa-face-meh"></i></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php echo e($cards->appends(request()->query())->links(template().'partials.pagination')); ?>

                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>



<?php echo $__env->make(template() . 'layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/themes/light/frontend/card/index.blade.php ENDPATH**/ ?>