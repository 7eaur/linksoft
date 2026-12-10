const assert = require('node:assert/strict');
const fs = require('node:fs');
const test = require('node:test');
const vm = require('node:vm');
const path = require('node:path');

const appRoot = path.resolve(__dirname, '../..');
const template = fs.readFileSync(path.join(appRoot, 'resources/views/partials/catalog-search.blade.php'), 'utf8');
const script = template.match(/<script>([\s\S]+)<\/script>/)[1];
const english = JSON.parse(fs.readFileSync(path.join(appRoot, 'resources/lang/en.json')));
const arabic = JSON.parse(fs.readFileSync(path.join(appRoot, 'resources/lang/ar.json')));

function element() {
    return {
        children: [],
        listeners: {},
        classList: new Set(),
        addEventListener(event, callback) {
            this.listeners[event] = callback;
        },
        contains(target) {
            return target === this || this.children.includes(target);
        },
        append(...children) {
            this.children.push(...children);
        },
        appendChild(child) {
            this.append(child);
        },
        replaceChildren(...children) {
            this.children = children;
        },
    };
}

function search(dictionary, dismissOnClick = false) {
    const input = element();
    const results = element();
    results.classList.remove = results.classList.delete;
    const events = {};
    const pending = [];
    const options = {
        url: '/catalog-search',
        empty: dictionary['No results found.'],
        error: dictionary['Error occurred while searching.'],
        prompt: dictionary['Start typing to search...'],
        dismissOnClick,
        types: { 'card Service': dictionary['Card service'] },
    };

    vm.runInNewContext(script.replace('{{ Js::from($catalogSearch) }}', JSON.stringify(options)), {
        document: {
            getElementById(id) {
                return id === 'search-input' ? input : results;
            },
            createElement: element,
            addEventListener(event, callback) {
                events[event] = callback;
            },
        },
        axios: {
            get(url, { params }) {
                assert.equal(url, options.url);
                return new Promise((resolve, reject) => pending.push({ query: params.query, resolve, reject }));
            },
        },
    });

    return {
        results,
        events,
        enter(value) {
            input.value = value;
            return input.listeners.input();
        },
        get pending() {
            return pending;
        },
        message() {
            return results.children[0]?.children[0]?.textContent;
        },
        title() {
            return results.children[0]?.children[1]?.children[0]?.textContent;
        },
        subtitle() {
            return results.children[0]?.children[1]?.children[1]?.textContent;
        },
    };
}

test('localizes the empty state and keeps errors distinct in both languages', async () => {
    for (const dictionary of [arabic, english]) {
        const view = search(dictionary);
        await view.enter('  ');
        assert.equal(view.message(), dictionary['Start typing to search...']);

        const empty = view.enter('empty');
        view.pending.at(-1).resolve({ data: [] });
        await empty;
        assert.equal(view.message(), dictionary['No results found.']);

        const invalid = view.enter('invalid payload');
        view.pending.at(-1).resolve({ data: {} });
        await invalid;
        assert.equal(view.message(), dictionary['Error occurred while searching.']);

        const failed = view.enter('network error');
        view.pending.at(-1).reject(new Error('fixture'));
        await failed;
        assert.equal(view.message(), dictionary['Error occurred while searching.']);
    }
});

test('keeps the newest result and ignores a response after clearing the query', async () => {
    const view = search(arabic);
    const item = name => ({ name, typeOf: 'card Service', details_route: '/card/details/sample', preview: '/image.png' });
    const older = view.enter('old');
    const newest = view.enter('new');
    assert.deepEqual(view.pending.map(request => request.query), ['old', 'new']);

    view.pending[1].resolve({ data: [item('أحدث نتيجة')] });
    await newest;
    assert.equal(view.title(), 'أحدث نتيجة');
    assert.equal(view.subtitle(), 'خدمة بطاقة');

    view.pending[0].resolve({ data: [item('نتيجة قديمة')] });
    await older;
    assert.equal(view.title(), 'أحدث نتيجة');

    const later = view.enter('query to clear');
    await view.enter('');
    view.pending[2].reject(new Error('late response'));
    await later;
    assert.equal(view.message(), arabic['Start typing to search...']);
});

test('keeps the dashboard click dismissal', async () => {
    const view = search(arabic, true);
    view.events.click({ target: {} });
    assert.ok(view.results.classList.has('d-none'));
    await view.enter('');
    assert.ok(!view.results.classList.has('d-none'));
});
