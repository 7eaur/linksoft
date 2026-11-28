<!-- Header top section start -->
<div class="header-top-section">
    <?php
        $socialData = getSocialData();
    ?>
    <div class="container">
        <div class="top-bar">
            <ul class="contact-info">
                <li>
                    <a href="tel:<?php echo e($socialData['single']->description->footer_phone ?? ''); ?>">
                        <i class="fa-regular fa-headphones"></i>
                        <span><?php echo e($socialData['single']->description->footer_phone ?? ''); ?></span>
                    </a>
                </li>
                <li>
                    <a href="mailto:<?php echo e($socialData['single']->description->footer_email ?? ''); ?>">
                        <i class="fa-regular fa-envelope-open"></i>
                        <span><?php echo e($socialData['single']->description->footer_email ?? ''); ?></span>
                    </a>
                </li>
            </ul>
            <div class="right-side ">
                <ul class="social-box">
                    <?php $__currentLoopData = $socialData['multiple']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><a href="<?php echo e(@$item['media']->my_link); ?>" aria-label="<?php echo e(@$item['name']); ?>"><i
                                    class="<?php echo e(@$item['media']->icon); ?>"></i></a></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <a class="lang-currency-btn"
                   data-lang_data="<?php echo e(json_encode($socialData['language']->map(function($lang) {
                       return [
                           'short_name' => $lang->short_name,
                           'name' => $lang->name,
                           'flag_url' => getFile($lang->flag_driver, $lang->flag),
                       ];
                   }))); ?>"
                   data-currency_data="<?php echo e(json_encode(@$socialData['currency'])); ?>"
                   data-route="<?php echo e(route('settingChange')); ?>"
                   data-active_currency="<?php echo e(@$socialData['activeCurrency']); ?>"
                   data-default_lang="<?php echo e(@$socialData['defaultLanguage']['short_name']); ?>"
                   data-bs-toggle="modal"
                   data-bs-target="#lang-currency-modal">
                    <img
                        src="<?php echo e(getFile(@$socialData['defaultLanguage']['flag_driver'] ,@$socialData['defaultLanguage']['flag'])); ?>"
                        alt="<?php echo e(@$socialData['defaultLanguage']['name']); ?>" class="activeLang">
                    <?php echo e(@$socialData['defaultLanguage']['name']); ?>

                </a>
            </div>
        </div>
    </div>
</div>
<!-- Header top section end -->

<!-- Nav section start -->
<nav class="cusotm-nav sticky-top">
    <div class="mobile-menu d-lg-none">
        <nav id="mobile-menu">
            <ul>
                <?php echo renderHeaderMenu(getHeaderMenuData()); ?>

            </ul>
        </nav>
    </div>
    <div class="desktop-view">
        <div class="container">
            <div class="desktop-view-wrapper">
                <a href="<?php echo e(route('page', '/')); ?>" class="logo"><img
                        src="<?php echo e(getFile(basicControl()->logo_driver, basicControl()->logo)); ?>" alt="logo"></a>
                <div class="main-menu d-none d-lg-block">
                    <nav>
                        <ul>
                            <?php echo renderHeaderMenu(getHeaderMenuData()); ?>

                        </ul>
                    </nav>
                </div>
                <ul class="custom-nav">
                    <li class="nav-item">
                        <div class="search-box2 headerSearch" id="search-box2">
                            <input type="text" id="search-input" class="form-control"
                                   placeholder="<?php echo app('translator')->get('Search here...'); ?>" autocomplete="off">
                            <div class="search-btn2"><i class="far fa-search"></i></div>
                            <div class="search-result" id="search-result">
                            </div>
                            <?php $__env->startPush('script'); ?>
                                <script>
                                    'use strict';
                                    const searchInput = document.getElementById('search-input');
                                    const resultsContainer = document.getElementById('search-result');

                                    searchInput.addEventListener('input', function () {
                                        const searchTerm = searchInput.value.trim();
                                        if (searchTerm.length > 0) {
                                            axios.get('<?php echo e(route('navSearch')); ?>', {
                                                params: {query: searchTerm}
                                            })
                                                .then(response => {
                                                    resultsContainer.innerHTML = '';
                                                    if (Array.isArray(response.data)) {
                                                        response.data.forEach(item => {
                                                            const resultItem = document.createElement('a');
                                                            resultItem.href = item.details_route;
                                                            resultItem.classList.add('search-item');

                                                            resultItem.innerHTML = `
                                                            <div class="img-area">
                                                                <img src="${item.preview}" alt="${item.name}">
                                                            </div>
                                                            <div class="text-area">
                                                                <div class="title">${item.name}</div>
                                                                <div class="sub-title">${item.typeOf}</div>
                                                            </div>
                                                        `;

                                                            resultsContainer.appendChild(resultItem);
                                                        });
                                                    } else {
                                                        console.error('Expected an array but got:', response.data);
                                                        resultsContainer.innerHTML = '<div class="text-area p-3"><p class="mb-0">No results found.</p></div>';
                                                    }
                                                })
                                                .catch(error => {
                                                    console.error('Error fetching search results:', error);
                                                    resultsContainer.innerHTML = '<p>Error occurred while searching.</p>';
                                                });
                                        } else {
                                            resultsContainer.innerHTML = '<div class="text-area p-3"><p class="mb-0">No results found.</p></div>';
                                        }
                                    });

                                    searchInput.addEventListener('focus', function () {
                                        if (searchInput.value.trim().length === 0) {
                                            resultsContainer.innerHTML = '<div class="text-area p-3"><p class="mb-0">Start typing to search...</p></div>';
                                        }
                                    });

                                    searchInput.addEventListener('blur', function () {
                                        if (searchInput.value.trim().length === 0) {
                                            resultsContainer.innerHTML = '';
                                        }
                                    });
                                </script>
                            <?php $__env->stopPush(); ?>
                        </div>
                    </li>
                    <?php if(auth()->guard()->check()): ?>
                        <li class="nav-item">
                            <div class="shopping-cart">
                                <button class="dropdown-toggle">
                                    <div class="icon"><i class="fal fa-shopping-cart" aria-hidden="true"></i></div>
                                    <span class="count header-cart-notification">0</span>
                                </button>
                                <ul class="cart-dropdown">
                                    <div class="menu-cart-top">
                                        <h5 class="mb-0"><?php echo app('translator')->get('Products in cart'); ?></h5>
                                        <h5 class="menu-cart-top-count mb-0">0</h5>
                                    </div>
                                    <div class="dropdown-box cartItemsNav">

                                    </div>
                                    <div class="cart-bottom">
                                        <div class="sub-total total d-flex gap-2"><?php echo app('translator')->get('Subtotal'); ?>:
                                            <span class="subTotal" id="subTotal">0</span>
                                            <span class="ps-1 discountAmountSpan">(
                                                <span class="discountAmount" id="discountAmount"></span>
                                                <span class="ps-1"><?php echo app('translator')->get(' Discount'); ?></span>)</span></div>

                                        <div class="btn-area d-flex justify-content-between gap-2">
                                            <a href="<?php echo e(route('cart.user.fetch')); ?>"
                                               class="cmn-btn w-100"><span><?php echo app('translator')->get('View cart'); ?></span></a>
                                            <a href="#" class="cmn-btn2 w-100" id="checkoutButton"><?php echo app('translator')->get('checkout'); ?></a>
                                            <form id="checkoutForm" action="<?php echo e(route('card.user.buy')); ?>" method="POST"
                                                  style="display: none;">
                                                <?php echo csrf_field(); ?>
                                            </form>
                                        </div>
                                    </div>
                                </ul>
                            </div>
                        </li>

                        <?php $__env->startPush('script'); ?>
                            <script>
                                'use strict';
                                document.getElementById('checkoutButton').addEventListener('click', function (e) {
                                    e.preventDefault();
                                    document.getElementById('checkoutForm').submit();
                                });

                                cartCount();

                                function cartCount() {
                                    axios.get("<?php echo e(route('cart.user.cartCount')); ?>")
                                        .then(function (res) {
                                            if (res.data.status) {
                                                $('.header-cart-notification').text(res.data.cartCount);
                                                const sessionCard = res.data.sessionCard;
                                                const dropdownBox = $('.cartItemsNav');
                                                dropdownBox.empty();

                                                if (res.data.cartCount > 0) {
                                                    Object.values(sessionCard).forEach(item => {
                                                        const actualPrice = item.actualPrice;
                                                        const quantity = parseInt(item.quantity, 10);

                                                        const cartItemHtml = `
                                                        <li>
                                                            <a class="dropdown-item" href="#">
                                                                <img src="${item.image}" alt="dropdown-img">
                                                                <div class="text">
                                                                    <h6 class="title active">${item.name}</h6>
                                                                    <small class="price-quantity">${quantity} × ${actualPrice}</small>
                                                                </div>
                                                                <button class="close" type="button" data-id="${item.id}" onclick="remove(this)">
                                                                    <i class="fal fa-times" aria-hidden="true"></i>
                                                                </button>
                                                            </a>
                                                        </li>`;
                                                        dropdownBox.append(cartItemHtml);
                                                    });
                                                    $('.menu-cart-top-count').text(res.data.cartCount);
                                                    const subtotal = res.data.subTotal;
                                                    const discountAmount = res.data.totalDiscountAmount;

                                                    $('.subTotal').text(subtotal);
                                                    $('.discountAmount').text(discountAmount);
                                                } else {
                                                    dropdownBox.append('');
                                                    $('.menu-cart-top-count').text(0);
                                                    const subtotal = 0;
                                                    const discountAmount = 0;

                                                    $('.subTotal').text(subtotal);
                                                    $('.discountAmount').text(discountAmount);
                                                }
                                            }

                                        })
                                        .catch(function (error) {
                                            console.error(error);
                                        });
                                }

                                function remove(buttonElement) {
                                    let removeProductId = $(buttonElement).data('id');

                                    axios.post("<?php echo e(route('cart.user.remove')); ?>", {
                                        serviceId: removeProductId,
                                    })
                                        .then(function (response) {
                                            if (response.data.status) {
                                                cartCount();
                                                Notiflix.Notify.success(response.data.message);
                                            } else {
                                                Notiflix.Notify.failure(response.data.message);
                                            }
                                        })
                                        .catch(function (error) {
                                            console.error(error);
                                        });
                                }
                            </script>
                        <?php $__env->stopPush(); ?>
                        <?php echo $__env->make(template().'partials.user.pushNotify', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endif; ?>

                    <?php if(auth()->guard()->guest()): ?>
                        <li class="nav-item">
                            <a class="nav-link login-btn" href="<?php echo e(route('login')); ?>" aria-label="login-btn">
                                <span class="icon d-sm-block d-lg-none">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                    <?php echo app('translator')->get('Login'); ?>
                                </span>
                                <span class="d-none d-lg-block">
                                    <?php echo app('translator')->get('Login'); ?>
                                </span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if(auth()->guard()->check()): ?>
                        <li class="nav-item">
                            <div class="profile-box">
                                <div class="profile">
                                    <img src="<?php echo e(getFile(auth()->user()->image_driver, auth()->user()->image)); ?>"
                                         class="img-fluid"
                                         alt="<?php echo e(auth()->user()->firstname.' '. auth()->user()->lastname); ?>">
                                </div>
                                <ul class="user-dropdown">
                                    <li>
                                        <a href="<?php echo e(route('user.dashboard')); ?>"> <i
                                                class="fal fa-grid"></i> <?php echo app('translator')->get('Dashboard'); ?> </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo e(route('user.ticket.list')); ?>"> <i
                                                class="fal fa-user-headset"></i> <?php echo app('translator')->get('Support'); ?></a>
                                    </li>
                                    <li>
                                        <a href="<?php echo e(route('user.profile')); ?>"> <i
                                                class="fal fa-user-cog"></i> <?php echo app('translator')->get('Account Settings'); ?>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo e(route('logout')); ?>"
                                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="fal fa-sign-out-alt"></i>
                                            <?php echo app('translator')->get('Sign Out'); ?>
                                        </a>
                                        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST"
                                              class="d-none">
                                            <?php echo csrf_field(); ?>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    <?php endif; ?>

                </ul>
            </div>

        </div>
    </div>
</nav>

<div class="modal fade" id="lang-currency-modal" data-bs-keyboard="false" tabindex="-1"
     aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered ">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="staticBackdropLabel"><?php echo app('translator')->get('Select Language and Currency'); ?></h4>
                <button type="button" class="cmn-btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fa-light fa-xmark"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-body">
                    <form action="<?php echo e(route('settingChange')); ?>" method="POST">
                        <?php echo csrf_field(); ?>

                        <?php if(isset($languages) && !empty($languages)): ?>
                            <div class="row g-4">
                                <div class="col-12">
                                    <div id="formModal">
                                        <label class="form-label"><?php echo app('translator')->get('Select language'); ?></label>
                                        <select class="modal-select2-image langContainer" name="language">
                                            <?php $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($language->short_name); ?>"
                                                        data-flag="<?php echo e(getFile($language->flag_driver,$language->flag)); ?>"
                                                    <?php echo e(session()->get('lang') == $language->short_name ? 'selected':''); ?>>
                                                    <?php echo e($language->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if(isset($currencies) && !empty($currencies)): ?>
                            <div class="row g-4">
                                <div class="col-12">
                                    <div id="formModal">
                                        <label class="form-label"><?php echo app('translator')->get('Select Currency'); ?></label>
                                        <select class="modal-select2-image currencyContainer" name="currency">
                                            <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currecy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($currecy->id); ?>"
                                                    <?php echo e(session()->get('currency_code') == $currecy->code ? 'selected':''); ?>>
                                                    <?php echo e($currecy->name); ?>

                                                    (<?php echo e($currecy->symbol); ?>)
                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="mt-10">
                            <button type="submit" class="cmn-btn w-100 mt-10"><?php echo app('translator')->get('save'); ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .discountAmountSpan {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }
</style>
<!-- Nav section end -->
<?php /**PATH D:\server\htdocs\gamers-arena\project\resources\views/themes/dark/partials/nav.blade.php ENDPATH**/ ?>