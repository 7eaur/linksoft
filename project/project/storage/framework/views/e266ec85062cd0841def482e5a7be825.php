<meta content="<?php echo e(isset($pageSeo['meta_description']) ? $pageSeo['meta_description'] : ''); ?>" name="description">
<meta
    content="<?php echo e(is_array(@$pageSeo['meta_keywords']) ? implode(', ', @$pageSeo['meta_keywords']) : @$pageSeo['meta_keywords']); ?>"
    name="keywords">
<meta name="theme-color" content="<?php echo e(basicControl()->primary_color); ?>">
<meta name="author" content="<?php echo e(basicControl()->site_title); ?>">
<meta name="robots" content="<?php echo e(isset($pageSeo['meta_robots']) ? $pageSeo['meta_robots'] : 'index,follow'); ?>">

<meta property="og:type" content="website">
<meta property="og:site_name" content="<?php echo e(isset(basicControl()->site_title) ? basicControl()->site_title : ''); ?>">
<meta property="og:title" content="<?php echo e(isset($pageSeo['meta_title']) ? $pageSeo['meta_title'] : ''); ?>">
<meta property="og:description" content="<?php echo e(isset($pageSeo['og_description']) ? $pageSeo['og_description'] : ''); ?>">
<meta property="og:image" content="<?php echo e(@$pageSeo['meta_image']); ?>">

<meta name="twitter:card" content="<?php echo e(isset($pageSeo['meta_title']) ? $pageSeo['meta_title'] : ''); ?>">
<meta name="twitter:title" content="<?php echo e(isset($pageSeo['meta_title']) ? $pageSeo['meta_title'] : ''); ?>">
<meta name="twitter:description"
      content="<?php echo e(isset($pageSeo['meta_description']) ? $pageSeo['meta_description'] : ''); ?>">
<meta name="twitter:image" content="<?php echo e(@$pageSeo['meta_image']); ?>">

<?php /**PATH D:\server\htdocs\gamers-arena\project\resources\views/seo.blade.php ENDPATH**/ ?>