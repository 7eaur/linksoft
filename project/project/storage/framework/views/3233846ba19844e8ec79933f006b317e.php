<?php if(isset($dark_blog)): ?>
    <section class="blog-section">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <h2 class="mb-0" data-aos="fade-up" data-aos-duration="500"><?php echo e(@$dark_blog['single']['title']); ?></h2>
                <a href="<?php echo e(@$dark_blog['single']['media']->button_link); ?>" class="kew-btn" data-aos="fade-up" data-aos-duration="700">
                    <span class="kew-text"><?php echo e(@$dark_blog['single']['button']); ?></span>
                    <div class="kew-arrow">
                        <div class="kt-one"><i class="fa-regular fa-arrow-right-long"></i></div>
                        <div class="kt-two"><i class="fa-regular fa-arrow-right-long"></i></div>
                    </div>
                </a>
            </div>
            <div class="row g-4 justify-content-center g-4 mt-20">
                <?php $__currentLoopData = $dark_blog['multiple']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="500">
                        <div class="blog-box">
                            <a class="img-box" href="<?php echo e(route('blog.details', $item->slug)); ?>">
                                <img src="<?php echo e(getFile($item->blog_image_driver, $item->blog_image)); ?>" alt="blog-img">
                            </a>
                            <div class="text-box">
                                <ul class="meta">
                                    <li class="item">
                                        <span class="icon"><i class="fa-light fa-calendar-days"></i></span>
                                        <span><?php echo e(dateTime($item->created_at)); ?></span>
                                    </li>
                                    <li class="item tag">
                                        <a href="<?php echo e(route('blog', $item->slug)); ?>"><?php echo e(optional($item->category)->name); ?></a>
                                    </li>
                                </ul>
                                <h5 class="title">
                                    <a class="border-effect" href="<?php echo e(route('blog.details', $item->slug)); ?>">
                                        <?php echo e(optional($item->details)->title); ?>

                                    </a>
                                </h5>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php /**PATH D:\server\htdocs\gamers-arena\project\resources\views/themes/dark/sections/dark_blog.blade.php ENDPATH**/ ?>