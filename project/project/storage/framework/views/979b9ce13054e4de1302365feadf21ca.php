<?php if(basicControl()->cookie_status == 1): ?>
    <div id="cookieAlert" class="cookie-content" style="display: none;">
        <h4>
            <i class="fad fa-cookie-bite"></i>
            <?php echo app('translator')->get(basicControl()->cookie_heading); ?>
        </h4>
        <p>
            <?php echo app('translator')->get(\Illuminate\Support\Str::limit(basicControl()->cookie_description, 180)); ?>
            <?php echo app('translator')->get('By continuing to use our website, you agree to our'); ?>
            <a class="cookieSeemoreButton" href="<?php echo e(url('/cookie-policy')); ?>"><?php echo app('translator')->get(basicControl()->cookie_button); ?></a>
        </p>
        <div class="cookie-btns d-flex justify-content-center align-items-center gap-2">
            <a href="javascript:void(0);" class="cmn-btn justify-content-center text-light" type="button" onclick="acceptCookiePolicy()"><?php echo app('translator')->get('Accept'); ?></a>
            <a href="javascript:void(0);" class="cmn-btn close-btn text-light" type="button" onclick="closeCookieBanner()"><?php echo app('translator')->get('Close'); ?></a>
        </div>
    </div>

    <script>
        function acceptCookiePolicy() {
            localStorage.setItem("cookie_policy_accepted", "true");
            hideCookieBanner();
        }

        function closeCookieBanner() {
            hideCookieBanner();
        }

        function hideCookieBanner() {
            const banner = document.getElementById("cookieAlert");
            if (banner) {
                banner.style.display = "none";
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const hasAccepted = localStorage.getItem("cookie_policy_accepted");
            const banner = document.getElementById("cookieAlert");

            if (!hasAccepted && banner) {
                banner.style.display = "block"
            }
        });
    </script>
<?php endif; ?>
<?php /**PATH D:\server\htdocs\gamers-arena\project\resources\views/themes/dark/partials/cookie.blade.php ENDPATH**/ ?>