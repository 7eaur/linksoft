<div class="modal fade" id="delete" data-bs-backdrop="static" tabindex="-1" role="dialog"
     aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalHeader"><?php echo app('translator')->get('Delete Confirmation!'); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="deleteModalBody"><?php echo app('translator')->get('Are you certain you want to proceed with the deletion?'); ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" data-bs-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                <form action="" method="post" class="deleteModalRoute">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('delete'); ?>
                    <button type="submit" class="btn btn-soft-danger"><?php echo app('translator')->get('Yes'); ?></button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="MultipleDelete" tabindex="-1" role="dialog" aria-labelledby="MultipleDelete"
     data-bs-backdrop="static"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="userDeleteMultipleModalLabel"><i
                        class="fa-light fa-square-check"></i> <?php echo app('translator')->get('Confirmation'); ?></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="post">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <?php echo app('translator')->get('Would you like to delete the entirety of the selected data?'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                    <button type="submit" class="btn btn-primary delete-multiple"><?php echo app('translator')->get('Confirm'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Modal -->

<!-- Modal -->
<div class="modal fade" id="MultipleStatusChange" tabindex="-1" role="dialog" aria-labelledby="MultipleStatusChange"
     data-bs-backdrop="static"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="userStatusMultipleModalLabel"><i
                        class="fa-light fa-square-check"></i> <?php echo app('translator')->get('Confirmation'); ?></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="post">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <?php echo app('translator')->get('Are you looking to update the status for all the selected data?'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                    <button type="submit" class="btn btn-primary change-multiple"><?php echo app('translator')->get('Yes'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Modal -->

<!-- Modal -->
<div class="modal fade" id="MultipleTrendingChange" tabindex="-1" role="dialog" aria-labelledby="MultipleTrendingChange"
     data-bs-backdrop="static"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="userStatusMultipleModalLabel"><i
                        class="fa-light fa-square-check"></i> <?php echo app('translator')->get('Confirmation'); ?></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="post">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <?php echo app('translator')->get('Are you looking to update the trending status for all the selected data?'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                    <button type="submit" class="btn btn-primary trending-multiple"><?php echo app('translator')->get('Yes'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Modal -->

<!-- Modal -->
<div class="modal fade" id="MultipleOfferChange" tabindex="-1" role="dialog" aria-labelledby="MultipleOfferChange"
     data-bs-backdrop="static"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="userStatusMultipleModalLabel"><i
                        class="fa-light fa-square-check"></i> <?php echo app('translator')->get('Confirmation'); ?></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="post">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <?php echo app('translator')->get('Are you looking to update the offered status for all the selected data?'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                    <button type="submit" class="btn btn-primary offer-multiple"><?php echo app('translator')->get('Yes'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Modal -->

<!-- Modal -->
<div class="modal fade" id="MultipleRateUpdate" tabindex="-1" role="dialog" aria-labelledby="MultipleRateUpdate"
     data-bs-backdrop="static"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="userRateMultipleModalLabel"><i
                        class="fa-light fa-square-check"></i> <?php echo app('translator')->get('Confirmation'); ?></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="post">
                <?php echo csrf_field(); ?>
                <div class="modal-body" id="currencyRate">
                    <?php echo app('translator')->get('Would you like to apply the updated rate to all the selected data?'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                    <button type="submit" class="btn btn-primary rate-multiple"><?php echo app('translator')->get('Yes'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Modal -->

<div class="modal fade" id="trending" data-bs-backdrop="static" tabindex="-1" role="dialog"
     aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="trendingModalHeader"><?php echo app('translator')->get('Trending Confirmation!'); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p><?php echo app('translator')->get('Are you sure you want to mark this as trending?'); ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" data-bs-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                <form action="" method="get" class="trendingModalRoute">
                    <?php echo csrf_field(); ?>

                    <button type="submit" class="btn btn-soft-danger"><?php echo app('translator')->get('Yes'); ?></button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="multipleTrendingChange" tabindex="-1" role="dialog" aria-labelledby="MultipleDelete"
     data-bs-backdrop="static"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="multipleTrendingChangeModalLabel"><i
                        class="fa-light fa-square-check"></i> <?php echo app('translator')->get('Confirmation'); ?></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="post">
                <?php echo csrf_field(); ?>
                <?php echo method_field('put'); ?>

                <div class="modal-body">
                    <?php echo app('translator')->get('Are you sure you want to change the trending status for all the selected data?'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                    <button type="submit" class="btn btn-primary trending-multiple"><?php echo app('translator')->get('Confirm'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/admin/delete-modal.blade.php ENDPATH**/ ?>