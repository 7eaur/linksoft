'use strict';

function initCardPackages(config) {
    const picker = document.querySelector('[data-card-packages]');
    const summary = document.querySelector('[data-card-package-summary]');
    if (!picker || !summary) return;

    const selected = () => picker.querySelector('input[type="radio"]:checked:not(:disabled)');
    const quantity = summary.querySelector('#quantityNumber');
    const price = summary.querySelector('#showPrice');
    const discount = summary.querySelector('#showDiscount');
    const serviceId = summary.querySelector('#cardServiceId');
    const actions = [...summary.querySelectorAll('[data-card-action]')];
    const decrease = summary.querySelector('[data-card-quantity="-1"]');
    const increase = summary.querySelector('[data-card-quantity="1"]');
    let busy = false;

    function money(element, amount) {
        if (amount === null) {
            element.dataset.amount = '';
            element.textContent = '—';
            return;
        }
        const value = amount.toFixed(2);
        const gap = config.space ? ' ' : '';
        element.dataset.amount = value;
        element.textContent = config.position === 'left'
            ? config.symbol + gap + value : value + gap + config.code;
    }

    function sync() {
        const option = selected();
        const limit = option ? Number(option.dataset.max) : 1;
        const count = Math.max(1, Math.min(limit, Number.parseInt(quantity.value, 10) || 1));
        quantity.value = count;
        quantity.max = limit;
        quantity.disabled = !option;
        decrease.disabled = !option || count <= 1;
        increase.disabled = !option || count >= limit;
        actions.forEach(button => { button.disabled = !option || busy; });
        serviceId.value = option?.value ?? '';
        money(price, option ? Number(option.dataset.price) * count : null);
        money(discount, option ? Number(option.dataset.discount) * count : null);
        return option ? {serviceId: Number(option.value), quantity: count} : null;
    }

    picker.addEventListener('change', sync);
    quantity.addEventListener('change', sync);
    [decrease, increase].forEach(button => button.addEventListener('click', () => {
        quantity.value = (Number(quantity.value) || 1) + Number(button.dataset.cardQuantity);
        sync();
    }));

    actions.forEach(button => button.addEventListener('click', async () => {
        const order = sync();
        if (!order || busy) return;
        const buy = button.dataset.cardAction === 'buy';
        if (!config.loggedIn) {
            Notiflix.Notify.failure(buy ? config.messages.buyLogin : config.messages.cartLogin);
            return;
        }

        busy = true;
        sync();
        const ring = button.querySelector('span');
        ring.style.display = 'inline-block';
        try {
            const {data} = await axios.post(buy ? config.buyUrl : config.cartUrl, order);
            if (buy && data.status && data.route) {
                window.location.href = data.route;
            } else if (!buy && data.status) {
                Notiflix.Notify.success(config.messages.added);
                if (typeof cartCount === 'function') cartCount();
            } else {
                Notiflix.Notify.failure(data.message || config.messages.failed);
            }
        } catch {
            Notiflix.Notify.failure(config.messages.failed);
        } finally {
            ring.style.display = 'none';
            busy = false;
            sync();
        }
    }));

    sync();
}
