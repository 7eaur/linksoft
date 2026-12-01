document.querySelectorAll('[data-uc-countdown]').forEach((timer) => {
    const end = Date.parse(timer.dataset.ucCountdown);
    if (!Number.isFinite(end)) return;

    const update = () => {
        const remaining = Math.max(0, Math.ceil((end - Date.now()) / 1000));
        const clock = [Math.floor(remaining / 3600), Math.floor(remaining / 60) % 60, remaining % 60];
        timer.textContent = clock.map((value) => String(value).padStart(2, '0')).join(':');
        return remaining > 0;
    };

    if (update()) {
        const interval = window.setInterval(() => {
            if (!update()) window.clearInterval(interval);
        }, 1000);
    }
});
