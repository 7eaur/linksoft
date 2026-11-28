
<?php $__env->startSection('page_title', __('Plugin Controls')); ?>
<?php $__env->startSection('content'); ?>
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link"
                                                           href="javascript:void(0)"><?php echo app('translator')->get('Dashboard'); ?></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo app('translator')->get('Settings'); ?></li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo app('translator')->get('Plugin Controls'); ?></li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title"><?php echo app('translator')->get('Plugin Controls'); ?></h1>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-3">
                <?php echo $__env->make('admin.control_panel.components.sidebar', ['settings' => config('generalsettings.plugin'), 'suffix' => ''], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-lg-7">
                <div class="d-grid gap-3 gap-lg-5">
                    <div id="socialAccountsSection" class="card">
                        <div class="card-header">
                            <h4 class="card-title"><?php echo app('translator')->get("Plugin Configuration"); ?></h4>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-lg list-group-flush list-group-no-gutters">
                                    <div class="list-group-item">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <img class="avatar avatar-xs avatar-4x3 list-group-icon"
                                                     src="<?php echo e(asset('assets/admin/plugin/tawk.png')); ?>"
                                                     alt="Plugin Image">
                                            </div>

                                            <div class="flex-grow-1 ms-3">
                                                <div class="row align-items-center">
                                                    <div class="col-sm mb-2 mb-sm-0">
                                                        <h4 class="mb-0"><?php echo app('translator')->get('Tawk'); ?></h4>
                                                        <p class="fs-5 text-body mb-0"><?php echo app('translator')->get("Message your customers,they'll love you for it"); ?></p>
                                                    </div>
                                                    <div class="col-sm-auto">
                                                        <a class="btn btn-white btn-sm"
                                                           href="<?php echo e(route('admin.tawk.configuration')); ?>">
                                                            <i class="bi-pencil-fill me-1"></i> <?php echo app('translator')->get("Edit"); ?>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Item -->

                                    <!-- Item -->
                                    <div class="list-group-item">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <img class="avatar avatar-xs avatar-4x3 list-group-icon"
                                                     src="<?php echo e(asset('assets/admin/plugin/messenger.png')); ?>"
                                                     alt="FB Image">
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <div class="row align-items-center">
                                                    <div class="col-sm mb-2 mb-sm-0">
                                                        <h4 class="mb-0"><?php echo app('translator')->get("FB Messenger"); ?></h4>
                                                        <p class="fs-5 text-body mb-0"><?php echo app('translator')->get("Message your customers,they'll love you for it"); ?></p>
                                                    </div>
                                                    <div class="col-sm-auto">
                                                        <a class="btn btn-white btn-sm"
                                                           href="<?php echo e(route('admin.fb.messenger.configuration')); ?>">
                                                            <i class="bi-pencil-fill me-1"></i> <?php echo app('translator')->get("Edit"); ?>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Item -->

                                    <!-- Item -->
                                    <div class="list-group-item">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <img class="avatar avatar-xs avatar-4x3 list-group-icon"
                                                     src="<?php echo e(asset('assets/admin/plugin/reCaptcha.png')); ?>"
                                                     alt="Plugin Image">
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <div class="row align-items-center">
                                                    <div class="col-sm mb-2 mb-sm-0">
                                                        <h4 class="mb-0"><?php echo app('translator')->get("Google Recaptcha"); ?></h4>
                                                        <p class="fs-5 text-body mb-0"><?php echo app('translator')->get("reCAPTCHA protects your website from fraud and abuse."); ?></p>
                                                    </div>
                                                    <div class="col-sm-auto d-flex align-items-center">
                                                            <div class="form-check form-switch form-switch-google">
                                                                <input type="hidden" name="google_recaptcha" value="0">
                                                                <input class="form-check-input" name="google_recaptcha"
                                                                       type="checkbox" id="activeRecaptchaGoogle"
                                                                       value="1" <?php echo e($basicControl->google_recaptcha == 1 ? 'checked' : ''); ?>>
                                                                <label class="form-check-label"
                                                                       for="activeRecaptchaGoogle"></label>
                                                                <?php $__errorArgs = ['active_recaptcha'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                                <span class="invalid-feedback"><?php echo e($message); ?></span>
                                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                            </div>

                                                            <a class="btn btn-white btn-sm"
                                                               href="<?php echo e(route('admin.google.recaptcha.configuration')); ?>">
                                                                <i class="bi-pencil-fill me-1"></i> <?php echo app('translator')->get("Edit"); ?>
                                                            </a>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Item -->

                                    <!-- Item -->
                                    <div class="list-group-item">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <img class="avatar avatar-xs avatar-4x3 list-group-icon"
                                                     src="<?php echo e(asset('assets/admin/plugin/manual_recaptcha.svg')); ?>"
                                                     alt="Google Analytics Image">
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <div class="row align-items-center">
                                                    <div class="col-sm mb-2 mb-sm-0">
                                                        <h4 class="mb-0"><?php echo app('translator')->get('Manual Recaptcha'); ?></h4>
                                                        <p class="fs-5 text-body mb-0"><?php echo app('translator')->get("reCAPTCHA protects your website from fraud and abuse."); ?></p>
                                                    </div>
                                                    <div class="col-sm-auto d-flex align-items-center">

                                                            <div class="form-check form-switch form-switch-manual">
                                                                <input type="hidden" name="manual_recaptcha" value="0">
                                                                <input class="form-check-input" name="manual_recaptcha"
                                                                       type="checkbox" id="activeRecaptchaManual"
                                                                       value="1" <?php echo e($basicControl->manual_recaptcha == 1 ? 'checked' : ''); ?>>
                                                                <label class="form-check-label"
                                                                       for="activeRecaptchaManual"></label>
                                                                <?php $__errorArgs = ['active_recaptcha'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                                <span class="invalid-feedback"><?php echo e($message); ?></span>
                                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                            </div>

                                                            <a class="btn btn-white btn-sm"
                                                               href="<?php echo e(route('admin.manual.recaptcha')); ?>">
                                                                <i class="bi-pencil-fill me-1"></i> <?php echo app('translator')->get("Edit"); ?>
                                                            </a>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Item -->
                                    <!-- Item -->
                                    <div class="list-group-item">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <img class="avatar avatar-xs avatar-4x3 list-group-icon"
                                                     src="<?php echo e(asset('assets/admin/plugin/analytics.png')); ?>"
                                                     alt="Google Analytics Image">
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <div class="row align-items-center">
                                                    <div class="col-sm mb-2 mb-sm-0">
                                                        <h4 class="mb-0"><?php echo app('translator')->get('Google Analytics'); ?></h4>
                                                        <p class="fs-5 text-body mb-0"><?php echo app('translator')->get("Google Analytics is a web analytics service offered by Google"); ?></p>
                                                    </div>
                                                    <div class="col-sm-auto">
                                                        <a class="btn btn-white btn-sm"
                                                           href="<?php echo e(route('admin.google.analytics.configuration')); ?>">
                                                            <i class="bi-pencil-fill me-1"></i> <?php echo app('translator')->get("Edit"); ?>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Item -->
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        'use strict';
        $(document).ready(function () {
            $(document).on('click', '.form-switch-google, .form-switch-manual', function () {

                const googleRecaptcha = $('#activeRecaptchaGoogle').prop('checked') ? '1' : '0';
                const manualRecaptcha = $('#activeRecaptchaManual').prop('checked') ? '1' : '0';
                $.ajax({
                    url: "<?php echo e(route('admin.active.recaptcha')); ?>",
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        googleRecaptcha,
                        manualRecaptcha
                    },
                    success: function (response) {
                        if (response.success) {
                            Notiflix.Notify.success(response.message);
                        }
                        if (response.success === false) {
                            Notiflix.Notify.warning(response.message);
                        }
                    },
                    error: function (error) {
                        console.error('AJAX Error:', error);
                    }
                });
            });

        });
    </script>
<?php $__env->stopPush(); ?>





<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/admin/plugin_controls/plugin_config.blade.php ENDPATH**/ ?>