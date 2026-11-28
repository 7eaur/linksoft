<?php $__env->startSection('page_title', __(getTitle($settings))); ?>
<?php $__env->startSection('content'); ?>
    <div class="content container-fluid" id="setting-section">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link" href="javascript:void(0)"><?php echo app('translator')->get('Dashboard'); ?></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo e(__(getTitle($settings))); ?></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>


        <div class="row">
            <?php $__empty_1 = true; $__currentLoopData = $settingsDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php if(isset($detail['route'])): ?>
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <div class="card h-100">
                            <div class="d-flex flex-row p-4 gap-4 justify-items-center">
                                <span class="card-icon ">
                                    <i class="text-primary <?php echo e($detail['icon'] ?? ''); ?>"></i>
                                </span>
                                <div class="d-flex flex-column">
                                    <h5><?php echo e(__(getTitle($key))); ?></h5>
                                    <span class=""><?php echo e(__($detail['short_description'] ?? '')); ?></span>
                                    <span class="mt-1 link-text">
                                    <a href="<?php echo e(getRoute($detail['route'], $detail['route_segment'] ?? null)); ?>"><?php echo app('translator')->get('Change Setting'); ?>
                                        <i class="fa-sharp fa-light fa-chevron-right"></i>
                                    </a>
                                </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/admin/control_panel/settings.blade.php ENDPATH**/ ?>