<div class="navbar-expand-lg navbar-vertical mb-3 mb-lg-5">
    <!-- Navbar Toggle -->
    <div class="d-grid">
        <button type="button" class="navbar-toggler btn btn-white mb-3"
                data-bs-toggle="collapse" data-bs-target="#navbarVerticalNavMenu"
                aria-label="Toggle navigation" aria-expanded="false"
                aria-controls="navbarVerticalNavMenu">
                <span class="d-flex justify-content-between align-items-center">
                    <span class="text-dark"><?php echo app('translator')->get('Menu'); ?></span>
                    <span class="navbar-toggler-default">
                        <i class="bi-list"></i>
                    </span>
                    <span class="navbar-toggler-toggled">
                        <i class="bi-x"></i>
                    </span>
                </span>
        </button>
    </div>
    <!-- End Navbar Toggle -->
    <div id="navbarVerticalNavMenu" class="collapse navbar-collapse">
        <ul id="navbarSettings"
            class="js-sticky-block js-scrollspy card card-navbar-nav nav nav-tabs nav-lg nav-vertical"
            data-hs-sticky-block-options='{
                                "parentSelector": "#navbarVerticalNavMenu",
                                "targetSelector": "#header",
                                "breakpoint": "lg",
                                "startPoint": "#navbarVerticalNavMenu",
                                "endPoint": "#stickyBlockEndPoint",
                                "stickyOffsetTop": 20
                        }'>
            <h4 class="ms-3"><?php echo app('translator')->get("Jump To"); ?></h4>

            <?php $__currentLoopData = $settings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $setting): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(isMenuActive($setting['route'])); ?>"
                       href="<?php echo e(getRoute($setting['route'], $setting['route_segment'] ?? null)); ?>">
                        <i class="<?php echo e($setting['icon']); ?> nav-icon"></i>
                        <?php echo e(__(getTitle($key.' '.$suffix))); ?>

                    </a>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
</div>


<?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/admin/control_panel/components/sidebar.blade.php ENDPATH**/ ?>