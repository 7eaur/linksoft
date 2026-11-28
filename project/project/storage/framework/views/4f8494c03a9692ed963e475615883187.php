<?php $__env->startSection('title', trans('Shop Now')); ?>

<?php $__env->startSection('content'); ?>
    <section class="products-section">
        <div class="container">
            <div class="row g-4 g-xxl-5">
                <div class="col-lg-4">
                    <div class="d-none d-lg-block">
                        <form action="<?php echo e(route('buy')); ?>" method="get">
                            <div class="sidebar-widget-area">
                                <h5 class="widget-title"><?php echo app('translator')->get('Search'); ?></h5>
                                <div class="search-box">
                                    <input type="text" class="form-control" name="search" placeholder="Search here..."
                                           value="<?php echo e(old('search',request()->search)); ?>">
                                    <button type="submit" class="search-btn"><i class="far fa-search"></i></button>
                                </div>
                            </div>
                        </form>
                        <form id="filterForm" action="<?php echo e(route('buy')); ?>" method="get">
                            <div class="sidebar-widget-area">
                                <h5 class="widget-title"><?php echo app('translator')->get('Filter by price'); ?></h5>
                                <div class="range-area">
                                    <input type="text" class="js-range-slider priceRange" name="my_range"
                                           value="<?php echo e(request('my_range', $min.';'.$max)); ?>">
                                </div>
                            </div>
                            <?php if(isset($category) && $category->count() > 0): ?>
                                <div class="sidebar-widget-area">
                                    <h5 class="widget-title"><?php echo app('translator')->get('Categories'); ?></h5>
                                    <div class="checkbox-categories-area">
                                        <div class="section-inner">
                                            <div class="categories-list">
                                                <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                               name="category[]"
                                                               value="<?php echo e(slug(optional($cat->details)->name)); ?>"
                                                               id="flexCheckChecked<?php echo e($key); ?>"
                                                            <?php echo e(in_array(slug(optional($cat->details)->name), (array) request('category')) ? 'checked' : ''); ?>>
                                                        <label class="form-check-label"
                                                               for="flexCheckChecked<?php echo e($key); ?>">
                                                            <span><?php echo e(optional($cat->details)->name); ?></span>
                                                            <span class="">(<?php echo e($cat->active_post_count); ?>)</span>
                                                        </label>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="mobile-filter-bar d-lg-none">
                        <button class="cmn-btn mb-10" type="button" data-bs-toggle="offcanvas"
                                data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
                            <i class="fa-regular fa-filter-list"></i>
                            <?php echo app('translator')->get('Filters'); ?>
                        </button>
                    </div>
                    <div class="row justify-content-between align-items-center gap-2">
                        <div class="col-auto">
                            <h6><?php echo e(str_pad($sellPost->total(), 2, '0', STR_PAD_LEFT)); ?><?php echo app('translator')->get(' Items found'); ?></h6>
                        </div>
                        <div class="col-auto">
                            <div class="d-flex align-items-center gap-2">
                                <span><?php echo app('translator')->get('Sort By'); ?></span>
                                <form id="sortForm" action="<?php echo e(route('buy')); ?>" method="get">
                                    <div class="nice-select-section">
                                        <select class="nice-select right" name="sort" id="sortSelect">
                                            <option value="all"
                                                    data-display="All Type" <?php echo e(request()->sort == 'all' ? 'selected' : ''); ?>>
                                                <?php echo app('translator')->get('All Type'); ?>
                                            </option>
                                            <option value="ltoh" <?php echo e(request()->sort == 'ltoh' ? 'selected' : ''); ?>>
                                                <?php echo app('translator')->get('Price'); ?> <sub><?php echo app('translator')->get('(Low To High)'); ?></sub>
                                            </option>
                                            <option value="htol" <?php echo e(request()->sort == 'htol' ? 'selected' : ''); ?>>
                                                <?php echo app('translator')->get('Price'); ?> <sub><?php echo app('translator')->get('(High To Low)'); ?></sub>
                                            </option>
                                        </select>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="mt-20">
                        <div class="row g-4">
                            <?php $__empty_1 = true; $__currentLoopData = $sellPost; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="col-xl-4 col-lg-6 col-sm-6">
                                    <div class="product-box3">
                                        <div class="img-box owl-carousel owl-theme img-carousel">
                                            <?php $__currentLoopData = $item->image; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="item">
                                                    <img src="<?php echo e(getFile($item->image_driver, $img)); ?>"
                                                         alt="<?php echo e('Image '.$key+1); ?>">
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                        <div class="text-box">
                                            <a class="title"
                                               href="<?php echo e(route('sellPost.details',[slug($item->title), $item->id])); ?>"><?php echo e($item->title ?? ''); ?></a>
                                            <div class="d-flex justify-content-between">
                                                <div class="price"><?php echo app('translator')->get('Price: '); ?>
                                                    <span><?php echo e(userCurrencyPosition($item->price)); ?></span></div>
                                                <div class="d-flex justify-content-between gap-3 mt-2">
                                                    <small>
                                                        <p
                                                            class="cursor-pointer"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-html="true"
                                                            title="
                                                           <?php $__currentLoopData = $item->post_specification_form; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $extra): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                               <?php if($index >= 2): ?>
                                                                   <?php echo e(formatFieldName($extra->field_name)); ?> : <?php echo e($extra->field_value); ?><br>
                                                               <?php endif; ?>
                                                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                           ">
                                                            <i class="fa-regular fa-hand-pointer ps-1 text-warning miniIco"></i>
                                                        </p>
                                                    </small>
                                                </div>
                                            </div>
                                            <hr class="cmn-hr3">
                                            <a class="make-offer-btn makeOffer" data-resource="<?php echo e($item->id); ?>"
                                               data-bs-toggle="modal"
                                               data-bs-target="#makeOffer"><?php echo app('translator')->get('make offer'); ?> <i
                                                    class="fa-regular fa-circle-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <?php echo $__env->make('empty', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            <?php endif; ?>
                            <?php echo e($sellPost->appends(request()->query())->links(template().'partials.pagination')); ?>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- Modal for Make Offer -->
    <div class="modal fade" id="makeOffer" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content ">
                <div class="modal-header modal-colored-header bg-custom">
                    <h4 class="modal-title" id="myModalLabel"><?php echo app('translator')->get('Make Offer'); ?></h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                </div>

                <form action="<?php echo e(route('user.sellPostOffer')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="customize-modal">
                            <input type="hidden" class="sell_post_id" name="sell_post_id" value="">
                            <div class="form-group">
                                <label for="amount" class="font-weight-bold"> <?php echo app('translator')->get('Amount'); ?> </label>
                                <div class="mb-3">
                                    <div class="input-group">
                                        <input type="text" name="amount" class="form-control earn" required/>
                                        <button class="cmn-btn copy-btn"
                                                type="button"><?php echo e(basicControl()->base_currency); ?></button>
                                    </div>
                                    <?php $__errorArgs = ['amount'];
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
                            <div>
                                <div class="form-group">
                                    <label for="description" class="font-weight-bold"> <?php echo app('translator')->get('Description'); ?> </label>
                                    <textarea name="description" rows="2" class="form-control custom earn" value=""
                                              required></textarea>
                                </div>
                                <?php $__errorArgs = ['description'];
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
                    <div class="modal-footer">
                        <button type="submit" class="cmn-btn"><?php echo app('translator')->get('Submit'); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('style'); ?>
    <style>
        .make-offer-btn {
            cursor: pointer;
        }
    </style>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('script'); ?>

    <script>
        'use strict';
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.form-check-input').forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    document.getElementById('filterForm').submit();
                });
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        $(document).ready(function () {
            let delayTimer;
            $(".js-range-slider").ionRangeSlider({
                type: "double",
                min: <?php echo e((int) $rangeMin); ?>,
                max: <?php echo e((int) $rangeMax); ?>,
                from: <?php echo e((int) ($min ?? $rangeMin)); ?>,
                to: <?php echo e((int) ($max ?? $rangeMax)); ?>,
                grid: false,
                onFinish: function (data) {
                    clearTimeout(delayTimer);
                    delayTimer = setTimeout(() => {
                        document.getElementById('filterForm').submit();
                    }, 1000);
                }
            });
            $('#sortSelect').on('change', function () {
                console.log('Here');
                $('#sortForm').submit();
            });

            $('.makeOffer').on('click', function () {
                $('.sell_post_id').val($(this).data('resource'));
            })
        })

    </script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make(template() . 'layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/themes/dark/frontend/sell_post/sell-post.blade.php ENDPATH**/ ?>