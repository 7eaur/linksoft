@php
    $catalogSearch = [
        'url' => route('navSearch'),
        'empty' => __('No results found.'),
        'error' => __('Error occurred while searching.'),
        'prompt' => __('Start typing to search...'),
        'dismissOnClick' => $dismissOnClick ?? false,
        'types' => [
            'card' => __('Card'),
            'card Service' => __('Card service'),
            'topUp' => __('Direct Top Up'),
            'topUp Service' => __('Top-up service'),
        ],
    ];
@endphp
<script>
    (() => {
        'use strict';

        const options = {{ Js::from($catalogSearch) }};
        const input = document.getElementById('search-input');
        const results = document.getElementById('search-result');

        if (!input || !results) {
            return;
        }

        let requestNumber = 0;

        function showMessage(message) {
            const container = document.createElement('div');
            container.className = 'text-area p-3';
            const paragraph = document.createElement('p');
            paragraph.className = 'mb-0';
            paragraph.textContent = message;
            container.appendChild(paragraph);
            results.replaceChildren(container);
        }

        function renderResult(item) {
            const link = document.createElement('a');
            link.href = item.details_route;
            link.className = 'search-item';

            const imageArea = document.createElement('div');
            imageArea.className = 'img-area';
            const image = document.createElement('img');
            image.src = item.preview;
            image.alt = item.name;
            imageArea.appendChild(image);

            const textArea = document.createElement('div');
            textArea.className = 'text-area';
            const title = document.createElement('div');
            title.className = 'title';
            title.textContent = item.name;
            const subtitle = document.createElement('div');
            subtitle.className = 'sub-title';
            subtitle.textContent = Object.hasOwn(options.types, item.typeOf) ? options.types[item.typeOf] : '';
            textArea.append(title, subtitle);

            link.append(imageArea, textArea);
            return link;
        }

        input.addEventListener('input', async () => {
            const currentRequest = ++requestNumber;
            const query = input.value.trim();
            results.classList.remove('d-none');
            results.replaceChildren();

            if (!query) {
                showMessage(options.prompt);
                return;
            }

            try {
                const { data } = await axios.get(options.url, { params: { query } });
                if (currentRequest !== requestNumber) {
                    return;
                }

                if (!Array.isArray(data)) {
                    showMessage(options.error);
                    return;
                }

                const links = data.filter(item => item?.details_route).map(renderResult);
                if (links.length) {
                    results.replaceChildren(...links);
                } else {
                    showMessage(options.empty);
                }
            } catch {
                if (currentRequest === requestNumber) {
                    showMessage(options.error);
                }
            }
        });

        input.addEventListener('focus', () => {
            results.classList.remove('d-none');
            if (!input.value.trim()) {
                showMessage(options.prompt);
            }
        });

        input.addEventListener('blur', () => {
            if (!input.value.trim()) {
                results.replaceChildren();
            }
        });

        if (options.dismissOnClick) {
            document.addEventListener('click', event => {
                if (!input.contains(event.target) && !results.contains(event.target)) {
                    results.classList.add('d-none');
                }
            });
        }
    })();
</script>
