const assert = require('node:assert/strict');
const { execFileSync } = require('node:child_process');
const vm = require('node:vm');

const source = process.argv[2] ?? '55e286591ac09b60129153c364212d4d5f1067aa';
const app = source + ':project/project/';
const view = 'resources/views/themes/';
const storefronts = ['dark', 'light'];
const dashboards = ['daybreak', 'nightfall'];

function read(path) {
    return execFileSync('git', ['show', app + path], { encoding: 'utf8' });
}

function excerpt(text, startMarker, endMarker, path) {
    const start = text.indexOf(startMarker);
    const end = text.indexOf(endMarker, start + startMarker.length);
    assert.ok(start >= 0 && end > start, path);
    return text.slice(start, end);
}

const paymentViews = [
    ...storefronts.flatMap(theme => ['card', 'topUp'].map(kind => theme + '/frontend/' + kind + '/order.blade.php')),
    ...dashboards.map(dashboard => 'dark/user/' + dashboard + '/fund/add_fund.blade.php'),
];

for (const path of paymentViews) {
    const code = excerpt(read(view + path), 'function submitBtn(message)', 'function showCharge(', path);
    const rendered = {};
    const context = {
        amountStatus: false,
        $: selector => ({
            text(value) { rendered[selector] = value; },
            attr(name, value) { rendered[selector + ':' + name] = value; },
        }),
        message: 'المبلغ خارج الحد المسموح',
    };
    vm.runInNewContext(code + '\nsubmitBtn(message);', context, { filename: path });
    assert.equal(rendered['#note'], 'Note: ' + context.message, path);
    assert.equal(rendered['#submitBtn:disabled'], true, path);
    context.amountStatus = true;
    vm.runInNewContext('submitBtn(message);', context, { filename: path });
    assert.equal(rendered['#note'], '', path);
    assert.equal(rendered['#submitBtn:disabled'], false, path);
    console.log(path + ' invalid_note=EN_PREFIX_REPRODUCED valid_note=CLEARED');
}

for (const dashboard of dashboards) {
    const path = 'dark/user/' + dashboard + '/order/card/index.blade.php';
    const blade = read(view + path);
    const code = excerpt(blade, 'let message = "";', 'for (let i = 0; i < order_qty; i++)', path);
    for (const [stockShort, expected] of [[2, 'You have 2 more code in wait sending list'], [0, '']]) {
        let rendered;
        vm.runInNewContext(code, {
            stock_short: stockShort,
            $: selector => ({
                text(value) {
                    assert.equal(selector, '#message');
                    rendered = value;
                },
            }),
        }, { filename: path });
        assert.equal(rendered, expected, path);
    }
    console.log(path + ' outstanding=EN_MESSAGE_REPRODUCED zero_outstanding=EMPTY');
}
