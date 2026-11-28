<?php if(isset($dark_buy_game_id)): ?>
    <section class="buy-game-id-section">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-30">
                <div data-aos="fade-up" data-aos-duration="500">
                    <h2><?php echo e($dark_buy_game_id['single']['title'] ?? ''); ?></h2>
                    <p class="mb-0"><?php echo e($dark_buy_game_id['single']['sub_title'] ?? ''); ?></p>
                </div>
                <a href="<?php echo e($dark_buy_game_id['single']['media']->button_link); ?>" class="kew-btn" data-aos="fade-up" data-aos-duration="700">
                    <span class="kew-text"><?php echo e($dark_buy_game_id['single']['button'] ?? ' '); ?></span>
                    <div class="kew-arrow">
                        <div class="kt-one"><i class="fa-regular fa-arrow-right-long"></i></div>
                        <div class="kt-two"><i class="fa-regular fa-arrow-right-long"></i></div>
                    </div>
                </a>
            </div>

            <div class="row g-3 g-sm-4 justify-content-center">
                <?php $__currentLoopData = $dark_buy_game_id['gameCategory']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(isset($item['details']) && isset($item['details']['name'])): ?>
                        <div class="col-xl-2 col-md-3 col-6" data-aos="fade-up" data-aos-duration="500">
                            <div class="category-box">
                                <a href="<?php echo e(route('buy', ['category' => Str::slug($item['details']['name'])])); ?>" class="img-box">
                                    <img src="<?php echo e(getFile($item['image_driver'], $item['image'])); ?>" alt="<?php echo e($item['details']['name']); ?>" />
                                </a>
                                <div class="text-box">
                                    <a href="<?php echo e(route('buy', ['category' => Str::slug($item['details']['name'])])); ?>" class="title"><?php echo e($item['details']['name']); ?></a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

        </div>
    </section>
<?php endif; ?>
<?php /**PATH D:\server\htdocs\gamers-arena\project\resources\views/themes/dark/sections/dark_buy_game_id.blade.php ENDPATH**/ ?>