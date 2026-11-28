
<?php $__env->startSection('page_title', __('Theme Settings')); ?>
<?php $__env->startSection('content'); ?>
    <div class="content container-fluid" id="homeStyles">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link"
                                                           href="javascript:void(0)"><?php echo app('translator')->get('Dashboard'); ?></a></li>
                            <li class="breadcrumb-item active"
                                aria-current="page"><?php echo app('translator')->get("Theme"); ?></li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title"><?php echo app('translator')->get("Active Theme"); ?></h1>
                </div>
            </div>
        </div>
        <div class="row d-flex justify-content-center">
            <?php $__currentLoopData = config('themes'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $theme): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-xl-5 <?php echo e(($key == 0) ? 'offset-xl-1' : ''); ?>  col-md-6 col-lg-6 mb-3 mb-md-5">
                    <div class="select-theme">
                        <label class="form-control" for="formControlRadio<?php echo e($key); ?>">
                            <span class="form-check">
                                <input type="radio" class="form-check-input" name="theme" data-theme_name="<?php echo e($theme['name']); ?>" value="<?php echo e($key); ?>"
                                       id="formControlRadio<?php echo e($key); ?>" <?php if(basicControl()->theme == $key): echo 'checked'; endif; ?>>
                                <img class="img-fluid w-100 themeImage"
                                     src="<?php echo e(asset($theme['preview'])); ?>"
                                     alt="Image Description">
                            </span>
                        </label>
                    </div>
                    <div class="text-center">
                        <h5 class="mb-0 bg-warning p-3"><?php echo app('translator')->get($theme['name']); ?></h5>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('style'); ?>
    <style>
        .form-control{
            max-width: 600px;
            width: 100%;
        }
    </style>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('script'); ?>
    <script>
        $(document).ready(function () {
            $('.form-check-input').on('change', function () {
                if ($(this).prop('checked')) {
                    let theme = $(this).val();
                    let theme_name = $(this).data('theme_name');
                    $.ajax({
                        url: '<?php echo e(route('admin.select.template')); ?>',
                        type: 'GET',
                        data: {
                            theme,
                            theme_name
                        },
                        success: function (response) {

                            Notiflix.Notify.success(response.message);
                        },
                        error: function (xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/admin/templete/home.blade.php ENDPATH**/ ?>