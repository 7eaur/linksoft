<?php
// Pinned Coupon methods only; no Laravel bootstrap, ORM, database, or seeder.
namespace Illuminate\Database\Eloquent { #[\AllowDynamicProperties] class Model {} }
namespace Carbon { class Carbon { public static function now() { return '2000-01-10 12:00:00'; } } }
namespace App\Models {
    class Order {
        public function __construct(public $order_for, public $amount, public $discount, public $orderDetails) {}
    }
}
namespace {
    class DetailFixture {
        public function __construct(public array $parents) {}
        public function pluck($field) {
            if ($field !== 'parent_id') throw new \RuntimeException('Unmodeled field');
            return new class($this->parents) {
                public function __construct(public array $values) {}
                public function all() { return $this->values; }
            };
        }
    }
    $input = json_decode(stream_get_contents(STDIN), true, 512, JSON_THROW_ON_ERROR);
    eval(substr($input['source'], 5));
    $cases = [];
    function outcome($id, $expected, $actual) {
        global $cases;
        $cases[] = compact('id', 'expected', 'actual') + ['result' => $expected === $actual ? 'PASS_UNIT_PHP' : 'FAIL_UNIT_PHP'];
    }
    foreach ([
        ['card-all-parents-permitted', 'card', [1,2], [1,2], [], true],
        ['card-one-parent-not-permitted', 'card', [1,3], [1,2], [], false],
        ['empty-order-not-permitted', 'card', [], [1], [], false],
        ['topup-permitted', 'topup', [8], [], [8], true],
        ['unknown-order-type-not-permitted', 'unknown', [1], [1], [1], false],
        ['duplicate-parent-does-not-require-duplicate-permission', 'card', [1,1], [1], [], true],
        ['numeric-parent-string-compares-equal', 'card', ['1'], [1], [], true],
        ['empty-allowlist-rejects', 'topup', [8], [], [], false],
    ] as [$id, $type, $parents, $cards, $topups, $expected]) {
        $coupon = new \App\Models\Coupon();
        $coupon->card_list = $cards;
        $coupon->top_up_list = $topups;
        $order = new \App\Models\Order($type, 100, 0, new DetailFixture($parents));
        outcome($id, $expected, $coupon->appliesTo($order));
    }
    foreach ([
        ['percent-restores-pre-coupon-subtotal', 90, 10, 'percent', 10, 10.0],
        ['flat-discount', 100, 0, 'flat', 5, 5.0],
        ['flat-clamped-to-subtotal', 100, 0, 'flat', 200, 100.0],
        ['percent-clamped-to-subtotal', 100, 0, 'percent', 120, 100.0],
        ['negative-discount-clamped-to-zero', 100, 0, 'flat', -10, 0.0],
        ['negative-subtotal-clamped-to-zero', -5, 0, 'flat', 2, 0.0],
        ['discount-rounded-to-two-decimals', 1, 0, 'percent', 33.333, 0.33],
        ['zero-subtotal', 0, 0, 'percent', 10, 0.0],
    ] as [$id, $amount, $previous, $type, $value, $expected]) {
        $coupon = new \App\Models\Coupon();
        $coupon->discount_type = $type;
        $coupon->discount = $value;
        $order = new \App\Models\Order('card', $amount, $previous, new DetailFixture([1]));
        outcome($id, $expected, $coupon->discountFor($order));
    }
    foreach ([
        ['disabled-label', 0, '2000-01-01 00:00:00', null, 'In-Active'],
        ['future-label', 1, '2000-01-11 00:00:00', null, 'Awaiting-Running'],
        ['running-label', 1, '2000-01-01 00:00:00', '2000-01-11 00:00:00', 'Running'],
        ['running-without-expiry-label', 1, '2000-01-01 00:00:00', null, 'Running'],
        ['past-label', 1, '2000-01-01 00:00:00', '2000-01-09 00:00:00', 'Expired'],
        ['exact-start-current-source-label', 1, '2000-01-10 12:00:00', '2000-01-11 00:00:00', 'Expired'],
        ['exact-end-current-source-label', 1, '2000-01-01 00:00:00', '2000-01-10 12:00:00', 'Expired'],
    ] as [$id, $status, $start, $end, $expected]) {
        $coupon = new \App\Models\Coupon();
        $coupon->status = $status;
        $coupon->start_date = $start;
        $coupon->end_date = $end;
        outcome($id, $expected, $coupon->getCheckStatusAttribute());
    }
    $failed = count(array_filter($cases, fn($case) => $case['result'] === 'FAIL_UNIT_PHP'));
    echo json_encode(['source_sha' => $input['source_sha'], 'source_path' => 'project/project/app/Models/Coupon.php',
        'source_sha256' => hash('sha256', $input['source']), 'php' => PHP_VERSION,
        'clock_fixture' => '2000-01-10 12:00:00', 'cases' => $cases, 'pass' => count($cases) - $failed,
        'fail' => $failed, 'exit_code' => $failed ? 1 : 0,
        'limits' => ['Original Coupon methods; Model, Order details, casts and Carbon clock are doubles.',
                    'Current-source status labels at equality boundaries are characterized, not approved as a policy.',
                    'No controller/HTTP authorization, real Carbon/timezone, ORM casting/serialization, DB uniqueness/locking or seeder executed.']],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), "\n";
    exit($failed ? 1 : 0);
}
