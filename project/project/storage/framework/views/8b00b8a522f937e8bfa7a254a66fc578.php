
<?php
    $siteTitle = basicControl()->site_title;
    $baseUrl = url('/').'/api/'
?>
<main>
    
    <?php echo $__env->make(template().'partials.docx.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="main-wrapper">
        <div class="row g-4">
            <div class="col-12">
                <h3 class="docs-section-title">
                    <?php echo app('translator')->get('Getting Started'); ?>
                </h3>
                <div class="docs-section" id="introduction">
                    <h4 class="docs-title"><?php echo app('translator')->get('#Introduction'); ?></h4>
                    <p>
                        <?php echo app('translator')->get("The $siteTitle API is organized around REST. Our API has predictable resource-oriented URLs, accepts form-encoded request bodies,
                                                    returns JSON-encoded responses, and uses standard HTTP response codes, authentication, and verbs"); ?>
                    </p>
                    <h4 class="docs-title"><?php echo app('translator')->get('API Protocols'); ?></h4>
                    <p><?php echo app('translator')->get("Our APIs follow the general principles of REST"); ?></p>
                    <ol>
                        <li class="mb-1 font-weight-bold">
                            <?php echo app('translator')->get("1. We use standard <code>GET, POST</code> requests to communicate and HTTP response codes to show status and errors."); ?>
                        </li>
                        <li class="mb-1 font-weight-bold">
                            <?php echo app('translator')->get("2. You can expect all responses to be returned as JSON."); ?>
                        </li>
                        <li class="mb-1 font-weight-bold">
                            <?php echo app('translator')->get("3. The API request should have a Content-Type of application/json."); ?>
                        </li>
                        <li class="mb-1 font-weight-bold">
                            <?php echo app('translator')->get("4. All endpoints require authentication with your API Keys."); ?>
                        </li>
                    </ol>
                </div>

                <div class="docs-section" id="authentication">
                    <h4 class="docs-title"><?php echo app('translator')->get('#Authentication'); ?></h4>
                    <h4 class="docs-title"><?php echo app('translator')->get('Retrieving your API Keys'); ?></h4>
                    <p><?php echo app('translator')->get("Your API keys are very vital to making requests successfully to our servers. To get your keys follow the instruction"); ?></p>
                    <ol>
                        <li class="mb-1 font-weight-bold">
                            <?php echo app('translator')->get("1. Log into your $siteTitle dashboard."); ?>
                        </li>
                        <li class="mb-1 font-weight-bold">
                            <?php echo app('translator')->get("2. Click Api Key from sidebar."); ?>
                        </li>
                        <li class="mb-1 font-weight-bold">
                            <?php echo app('translator')->get("3. Select the API Keys open in the Api Key section of the menu to view and copy your keys."); ?>
                        </li>
                    </ol>
                    <h4 class="docs-title"><?php echo app('translator')->get('Authorizing API calls'); ?></h4>
                    <p><?php echo app('translator')->get("All API calls on $siteTitle are authenticated. API requests made without authorization will fail with the status : failed."); ?></p>
                    <P><?php echo app('translator')->get("To authorize API calls from your server, pass your <code>YOUR_PUBLIC_KEY</code> and <code>YOUR_SECRET_KEY</code> as a header of api request. This means passing an Authorization header with a value of PublicKey: <code>YOUR_PUBLIC_KEY</code> and SecretKey: <code>YOUR_SECRET_KEY</code>"); ?></P>
                </div>
            </div>
        </div>
    </div>

    <?php echo $__env->make(template().'partials.docx.bearer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make(template().'partials.docx.category', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make(template().'partials.docx.top_up', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make(template().'partials.docx.card', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make(template().'partials.docx.order-list', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make(template().'partials.docx.campaign', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</main>

<style>
    body{
        background: var(--bg-color2);
    }
    .cmn-tabs2 .nav-pills .nav-link{
        color: #000;
    }

</style>
<?php /**PATH D:\server\htdocs\gamers-4\gameshop\resources\views/themes/light/sections/light_docx.blade.php ENDPATH**/ ?>