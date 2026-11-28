<!-- Brands sections start -->
<?php if(isset($light_brand)): ?>
    <section class="brands-section pt-20 pb-20">
        <div class="container">
            <div class="row">
                <div class="marquee-section">
                    <?php
                        $iteration = 2;
                    ?>
                    <div class="marquee marquee-left">
                        <?php for($i = 1; $i <= $iteration; $i++): ?>
                            <div class="marquee-item-wrapper">
                                <div class="marquee-item-box">
                                    <?php $__currentLoopData = $light_brand['multiple']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="brand-item"><?php echo e($item['item'] ?? ' '); ?></div>
                                        <div class="brand-item"><i class="<?php echo e($item['media']->icon ?? ' '); ?>"></i></div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Brands sections end -->
<?php /**PATH D:\server\htdocs\gamers-arena\project\resources\views/themes/light/sections/light_brand.blade.php ENDPATH**/ ?>