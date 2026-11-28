<?php if($paginator->hasPages()): ?>
    <div class="pagination-section">
        <nav class="overflow-auto">
            <ul class="pagination">
                
                <?php if($paginator->onFirstPage()): ?>
                    <li class="page-item"><a href="javascript:void(0);" class="page-link disabled-link"><i
                                class="fa-regular fa-angle-left"></i></a></li>
                <?php else: ?>
                    <li class="page-item"><a class="page-link" href="<?php echo e($paginator->previousPageUrl()); ?>"><i
                                class="fa-regular fa-angle-left"></i></a></li>
                <?php endif; ?>

                
                <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    
                    <?php if(is_string($element)): ?>
                        <li class="page-item">
                            <a class="page-link" href="javascript:void(0);"><?php echo e($element); ?></a>
                        </li>
                    <?php endif; ?>

                    
                    <?php if(is_array($element)): ?>
                        <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($page == $paginator->currentPage()): ?>
                                <li class="page-item active">
                                    <a class="page-link" href="#"><?php echo e($page); ?><span class="sr-only">(current)</span></a>
                                </li>
                            <?php else: ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <?php if($paginator->hasMorePages()): ?>
                    <li class="page-item"><a class="page-link" href="<?php echo e($paginator->nextPageUrl()); ?>"><i
                                class="fa-regular fa-angle-right"></i></a></li>
                <?php else: ?>
                    <li class="page-item"><a href="javascript:void(0);" class="page-link disabled-link"><i
                                class="fa-regular fa-angle-right"></i></a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
<?php endif; ?>
<?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/themes/dark/partials/pagination.blade.php ENDPATH**/ ?>