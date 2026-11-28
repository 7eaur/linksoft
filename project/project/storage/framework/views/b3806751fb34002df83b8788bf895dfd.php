<!-- Modal -->
<div class="modal fade" id="addBalanceModal" tabindex="-1" role="dialog" aria-labelledby="addBalanceModalLabel"
     data-bs-backdrop="static"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="addBalanceModalLabel">
                    <i class="fa-light fa-square-check"></i> <?php echo app('translator')->get('Manage Balance'); ?>
                </h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="post" class="setBalanceRoute">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="row mb-4">
                        <h5 class="col modal-title"><i class="bi bi-wallet me-2"></i><?php echo app('translator')->get("Balance"); ?></h5>
                        <div class="col-auto">
                            <span class="text-success user-balance"></span>
                        </div>
                    </div>
                    <label class="form-label" for="exampleFormControlInput1"><?php echo app('translator')->get("Enter Amount"); ?></label>
                    <input type="text" class="form-control" name="amount" placeholder="<?php echo app('translator')->get("Enter Amount"); ?>"
                           value="<?php echo e(old('amount')); ?>"
                           autocomplete="off">
                    <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback d-block"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <div class="input-group input-group-sm-vertical mt-3">
                        <label class="form-control" for="editUserModalAccountTypeModalRadioEg1_2">
                            <span class="form-check">
                              <input type="radio" class="form-check-input" name="balance_operation"
                                     id="editUserModalAccountTypeModalRadioEg1_2" value="1" checked>
                              <span class="form-check-label">
                                <i class="bi bi-plus"></i> <?php echo app('translator')->get("Add Balance"); ?>
                              </span>
                            </span>
                        </label>

                        <label class="form-control" for="editUserModalAccountTypeModalRadioEg1_1">
                        <span class="form-check">
                          <input type="radio" class="form-check-input" name="balance_operation"
                                 id="editUserModalAccountTypeModalRadioEg1_1" value="0">
                          <span class="form-check-label">
                            <i class="bi bi-dash me"></i> <?php echo app('translator')->get("Subtract Balance"); ?>
                          </span>
                        </span>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                    <button type="submit" class="btn btn-primary" id="confirmButton"><?php echo app('translator')->get('Confirm'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Modal -->


<?php $__env->startPush('script'); ?>
    <script>
        $(document).ready(function () {
            $('input[name="balance_operation"]').on('click', function () {
                $('input[name="balance_operation"]').not(this).prop('checked', false);
            });

            const form = document.querySelector('.setBalanceRoute');
            const confirmButton = document.getElementById('confirmButton');

            form.addEventListener('submit', function () {
                confirmButton.disabled = true;

                confirmButton.innerHTML = `
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                <?php echo app('translator')->get('Processing'); ?>
                `;
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/admin/user_management/components/update_balance_modal.blade.php ENDPATH**/ ?>