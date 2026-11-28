<div id="preloader">
    <img src="<?php echo e(asset(template(true).'img/preloader/game.png')); ?>" alt="...">
</div>

<style>
    .hidden {
        display: none !important;
    }
</style>
<script>
    window.addEventListener("load", function () {
        document.getElementById("preloader").classList.add("hidden");
    });
</script>
<?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/themes/light/partials/preloader.blade.php ENDPATH**/ ?>