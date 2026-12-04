<?php
// Reviewed pinned classes with detached memory records; no bootstrap or real files.
namespace Symfony\Component\HttpFoundation {
    class Response {
        public array $flashes = [];
        public function __construct(public $payload = null, public int $status = 200) {}
        public function with($key, $value) { $this->flashes[$key] = $value; return $this; }
        public function withInput() { return $this; }
        public function withErrors($errors) { $this->flashes['errors'] = true; return $this; }
        public function route($route) { $this->payload = $route; return $this; }
    }
}
namespace Illuminate\Database\Eloquent\Factories { trait HasFactory {} }
namespace Illuminate\Database\Eloquent {
    class Model {
        public static array $memory = [];
        protected array $data;
        public function __construct(array $data = []) { $this->data = $data; }
        public function __get($key) {
            if ($key === 'user') return (object)['id' => $this->data['user_id']];
            return $this->data[$key] ?? null;
        }
        public function __set($key, $value) { $this->data[$key] = $value; }
        public function __isset($key) { return isset($this->data[$key]); }
        public static function where($key, $value) { return (new \MemoryQuery(static::class))->where($key, $value); }
        public static function findOrFail($id) { return static::where('id', $id)->findOrFail($id); }
        public static function create($data) {
            $rows = self::$memory[static::class] ?? [];
            $data += ['id' => count($rows) + 1, 'status' => 0, 'created_at' => count($rows) + 1];
            self::$memory[static::class][] = $data;
            return new static($data);
        }
        public function save() {
            foreach (self::$memory[static::class] as &$row) if ($row['id'] === $this->data['id']) { $row = $this->data; return true; }
            throw new \RuntimeException('Synthetic record not found');
        }
        protected static function boot() {}
        public static function saved($callback) {} // ORM event lifecycle is intentionally not simulated.
    }
}
namespace Illuminate\Http {
    class Request {
        public function __construct(public array $data = []) {}
        public function __get($key) { return $this->data[$key] ?? null; }
        public function except(...$keys) { return array_diff_key($this->data, array_flip($keys)); }
        public function hasFile($key) { return false; }
        public function input($key) { return $this->data[$key] ?? null; }
    }
}
namespace Illuminate\Support\Facades {
    class Auth { public static function user() { return (object)['id' => 111]; } }
    class Validator { public static function make(...$args) { return new class { public function fails() { return false; } }; } }
    class Cache { public static function forget($key) { throw new \RuntimeException('ORM cache hook was not authorized for this unit fixture'); } }
}
namespace App\Traits {
    trait Notify {}
    trait Upload { public function fileUpload(...$args) { throw new \RuntimeException('File upload is forbidden in this unit fixture'); } }
}
namespace App\Http\Controllers { class Controller {} }
namespace {
    class MemoryList extends \ArrayObject {
        public function pluck($key) { return new self(array_map(fn($row) => is_object($row) ? $row->$key : $row[$key], $this->getArrayCopy())); }
        public function toArray() { return $this->getArrayCopy(); }
    }
    class MemoryQuery {
        private array $filters = [];
        private bool $latest = false;
        public function __construct(private string $model) {}
        public function where($key, $value) { $this->filters[] = fn($row) => ($row[$key] ?? null) == $value; return $this; }
        public function whereIn($key, $values) {
            $values = $values instanceof MemoryList ? $values->toArray() : $values;
            $this->filters[] = fn($row) => in_array($row[$key] ?? null, $values);
            return $this;
        }
        private function rows() {
            $rows = \Illuminate\Database\Eloquent\Model::$memory[$this->model] ?? [];
            foreach ($this->filters as $filter) $rows = array_values(array_filter($rows, $filter));
            if ($this->latest) usort($rows, fn($a, $b) => ($b['created_at'] ?? 0) <=> ($a['created_at'] ?? 0));
            return $rows;
        }
        public function latest() { $this->latest = true; return $this; }
        public function first() { $rows = $this->rows(); return $rows ? new $this->model($rows[0]) : null; }
        public function get() { return new MemoryList(array_map(fn($row) => new $this->model($row), $this->rows())); }
        public function pluck($key) { return new MemoryList(array_column($this->rows(), $key)); }
        public function findOrFail($id) { return $this->where('id', $id)->first() ?? throw new \RuntimeException('Synthetic record not found'); }
    }
    function auth() { return new class { public function id() { return 111; } }; }
    function redirect() { return new \Symfony\Component\HttpFoundation\Response('redirect', 302); }
    function back() { return new \Symfony\Component\HttpFoundation\Response('back', 302); }
    function response() { return new class { public function json($value, $status = 200) { return new \Symfony\Component\HttpFoundation\Response($value, $status); } }; }
    function now() { return '2000-01-01T00:00:00Z'; }
    function basicControl() { $GLOBALS['setting_reads']++; return (object)['isKycMandatory' => $GLOBALS['mandatory']]; }
    $input = json_decode(stream_get_contents(STDIN), true, 512, JSON_THROW_ON_ERROR);
    foreach ($input['sources'] as $source) eval(substr($source['source'], 5));
    $cases = [];
    function checkCase($id, $issue, $expected, $actual, $oracle = 'DEFENSIVE_ACCEPTANCE_EXPECTATION') {
        global $cases;
        $cases[] = compact('id', 'issue', 'expected', 'actual', 'oracle') + ['result' => $expected === $actual ? 'PASS_UNIT_PHP' : 'FAIL_UNIT_PHP'];
    }
    function fixtures($active, $records) {
        \Illuminate\Database\Eloquent\Model::$memory = [\App\Models\Kyc::class => [], \App\Models\UserKyc::class => []];
        foreach ($active as $id) \Illuminate\Database\Eloquent\Model::$memory[\App\Models\Kyc::class][] = ['id' => $id, 'status' => 1, 'name' => 'Synthetic schema', 'input_form' => (object)[]];
        foreach ($records as $i => $record) \Illuminate\Database\Eloquent\Model::$memory[\App\Models\UserKyc::class][] = $record + ['id' => $i + 1, 'user_id' => 111, 'created_at' => $i + 1];
        $GLOBALS['setting_reads'] = 0; $GLOBALS['mandatory'] = true;
    }
    $request = new \Illuminate\Http\Request();
    $next = fn($request) => new \Symfony\Component\HttpFoundation\Response('NEXT');
    $gateCases = [
        ['no-active-type', [], [], true],
        ['missing-submission', [1], [], false],
        ['only-pending', [1], [['kyc_id' => 1, 'status' => 0]], false],
        ['only-approved', [1], [['kyc_id' => 1, 'status' => 1]], true],
        ['only-rejected', [1], [['kyc_id' => 1, 'status' => 2]], false],
        ['both-types-approved', [1,2], [['kyc_id' => 1, 'status' => 1], ['kyc_id' => 2, 'status' => 1]], true],
        ['required-type-missing', [1,2], [['kyc_id' => 1, 'status' => 1]], false],
        ['all-types-need-approval-not-one', [1,2], [['kyc_id' => 1, 'status' => 1], ['kyc_id' => 2, 'status' => 0]], false],
        ['rejected-second-type-not-covered-by-approved-first', [1,2], [['kyc_id' => 1, 'status' => 1], ['kyc_id' => 2, 'status' => 2]], false],
        ['older-approval-does-not-override-latest-rejection', [1], [['kyc_id' => 1, 'status' => 1], ['kyc_id' => 1, 'status' => 2]], false],
        ['other-user-approval-not-counted', [1], [['kyc_id' => 1, 'status' => 1, 'user_id' => 222]], false],
    ];
    foreach ([\App\Http\Middleware\KYC::class, \App\Http\Middleware\apiKYC::class] as $class) {
        foreach ($gateCases as [$id, $active, $records, $expected]) {
            fixtures($active, $records);
            $response = (new $class())->handle($request, $next);
            checkCase($class . ':' . $id, 'A07-S14', $expected, $response->payload === 'NEXT');
        }
        fixtures([1], []); $GLOBALS['mandatory'] = false;
        (new $class())->handle($request, $next);
        checkCase($class . ':current-source-does-not-read-mandatory-setting', 'A07-S14', 0, $GLOBALS['setting_reads'], 'CURRENT_SOURCE_CHARACTERIZATION_NOT_POLICY_APPROVAL');
    }
    function submissionFixture($status) {
        fixtures([1], $status === null ? [] : [['kyc_id' => 1, 'status' => $status, 'kyc_info' => ['previous' => 'SYNTHETIC']]]);
        \Illuminate\Database\Eloquent\Model::$memory[\App\Models\Kyc::class][0]['input_form'] = (object)['fixture_note' => (object)[
            'validation' => 'required', 'type' => 'text', 'field_name' => 'fixture_note', 'field_label' => 'Synthetic note',
        ]];
        return new \Illuminate\Http\Request(['id' => 1, 'kycType' => 1, 'fixture_note' => 'SYNTHETIC-VALUE']);
    }
    foreach (['WEB', 'API'] as $channel) {
        foreach ([null, 0, 2] as $status) {
            $request = submissionFixture($status);
            if ($channel === 'WEB') (new \App\Http\Controllers\User\KycVerificationController())->verificationSubmit($request);
            else (new \App\Http\Controllers\Api\ProfileController())->kycSubmit($request);
            $count = count(\Illuminate\Database\Eloquent\Model::$memory[\App\Models\UserKyc::class]);
            checkCase($channel . ':submission-from-' . ($status ?? 'none'), 'A07-S13', $status === 2 ? 2 : 1, $count);
        }
    }
    $request = submissionFixture(null); (new \App\Http\Controllers\User\KycVerificationController())->verificationSubmit($request);
    $webInfo = \Illuminate\Database\Eloquent\Model::$memory[\App\Models\UserKyc::class][0]['kyc_info']['fixture_note'];
    $request = submissionFixture(null); (new \App\Http\Controllers\Api\ProfileController())->kycSubmit($request);
    $apiInfo = \Illuminate\Database\Eloquent\Model::$memory[\App\Models\UserKyc::class][0]['kyc_info']['fixture_note'];
    checkCase('web-preserves-field-label', 'A07-S13', 'Synthetic note', $webInfo['field_label']);
    checkCase('api-preserves-field-label', 'A07-S13', 'Synthetic note', $apiInfo['field_label']);
    checkCase('web-api-submitted-metadata-shape', 'A07-S13', array_keys($webInfo), array_keys($apiInfo));
    class ReviewHarness extends \App\Http\Controllers\Admin\KycController {
        public array $notificationObservedStatuses = [];
        public function userSendMailNotify($user, $type) {
            $this->notificationObservedStatuses[] = \Illuminate\Database\Eloquent\Model::$memory[\App\Models\UserKyc::class][0]['status'];
        }
    }
    fixtures([1], [['kyc_id' => 1, 'status' => 0]]); $review = new ReviewHarness();
    $review->action(new \Illuminate\Http\Request(['status' => 1]), 1);
    $saved = \Illuminate\Database\Eloquent\Model::$memory[\App\Models\UserKyc::class][0];
    checkCase('admin-approval-persists-status-and-time', 'A07-S13', [1, now()], [$saved['status'], $saved['approved_at']]);
    checkCase('admin-notifies-after-persistence', 'A07-S14', [1], $review->notificationObservedStatuses);
    fixtures([1], [['kyc_id' => 1, 'status' => 1, 'approved_at' => now()]]);
    (new ReviewHarness())->action(new \Illuminate\Http\Request(['status' => 2, 'rejected_reason' => 'SYNTHETIC-REASON']), 1);
    $saved = \Illuminate\Database\Eloquent\Model::$memory[\App\Models\UserKyc::class][0];
    checkCase('admin-rejection-persists-status-and-reason', 'A07-S13', [2, 'SYNTHETIC-REASON'], [$saved['status'], $saved['reason']]);
    checkCase('current-rejection-retains-previous-approval-time', 'A07-S13', now(), $saved['approved_at'], 'CURRENT_SOURCE_CHARACTERIZATION_NOT_POLICY_APPROVAL');
    $failed = count(array_filter($cases, fn($case) => $case['result'] === 'FAIL_UNIT_PHP'));
    echo json_encode(['batch' => 'A01-R06', 'source_sha' => $input['source_sha'], 'php' => PHP_VERSION,
        'cases' => $cases, 'pass' => count($cases) - $failed, 'fail' => $failed, 'exit_code' => $failed ? 1 : 0,
        'limits' => ['Original pinned methods; Eloquent queries/persistence, Request, Validator, notifications and cache lifecycle are doubles.',
                    'Defensive guard expectations require all active types approved and the latest request per type; policy finalization remains open in S14.',
                    'Current-source setting/retained-field characterization cases are not policy acceptance.',
                    'Only synthetic text fields and integer account identifiers; fileUpload is forbidden; no document/image or real identity read.',
                    'No HTTP auth pipeline, database FK/unique/locking/transaction/casting, actual validation, ORM cache hooks, network, queue, cron, seeder or migration executed.']],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), "\n";
    exit($failed ? 1 : 0);
}
