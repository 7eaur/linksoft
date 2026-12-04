<?php
// Actual pinned classes with memory-only dependencies. No Composer/app/DB/env.
namespace Illuminate\Bus { trait Queueable {} }
namespace Illuminate\Contracts\Queue { interface ShouldQueue {} }
namespace Illuminate\Foundation\Bus { trait Dispatchable {} }
namespace Illuminate\Queue { trait InteractsWithQueue {} trait SerializesModels {} }
namespace Illuminate\Database\Eloquent\Factories { trait HasFactory {} }
namespace Symfony\Component\HttpFoundation { class Response {public function __construct(public $payload=null,public $status=200){}} }
namespace Illuminate\Support\Facades { class Auth {public static function user(){return $GLOBALS['apiUser']??null;}} }
namespace Illuminate\Http { class Request {} }
namespace Illuminate\Database\Eloquent {
    #[\AllowDynamicProperties] class Model {
        public static $fakeRows=[];
        public static function firstOrCreate($key,$extra){
            foreach(self::$fakeRows as $r)if(array_intersect_assoc($r,$key)==$key)return $r;
            self::$fakeRows[]=array_merge($key,$extra);
        }
    }
}
namespace Illuminate\Foundation\Http { class FormRequest {} }
namespace Illuminate\Support {
    class Collection extends \ArrayObject {
        public function pluck($field) {return new self(array_map(fn($x)=>$x->$field,$this->getArrayCopy()));}
        public function each($cb) {foreach($this as $x)$cb($x);return $this;}
        public function where($key,$value){return new self(array_values(array_filter($this->getArrayCopy(),fn($x)=>(is_array($x)?$x[$key]:$x->$key)==$value)));}
        public function first(){return $this->getArrayCopy()[0]??null;}
        public function map($cb) {return new self(array_map($cb,$this->getArrayCopy()));}
    }
}
namespace Maatwebsite\Excel\Concerns { interface ToCollection {} interface FromCollection {} interface WithHeadings {} }
namespace App\Traits { trait Upload {} trait Notify {} }
namespace Carbon { class Carbon {public static function now(){return '2000-01-01T00:00:00Z';}public static function parse($value){return $value;}} }
namespace App\Jobs { class UserTrackingJob {public static function dispatch(...$args){$GLOBALS['dispatches'][]=self::class;}} }
namespace Facades\App\Services {
    class BasicCurl {public static $reply='{}',$fail=false;public static function curlGetRequestWithHeaders($url,$headers){if(self::$fail)throw new \RuntimeException('synthetic timeout');return self::$reply;}}
    class BasicService {public static $calls=0;public static function preparePaymentUpgradation($deposit){self::$calls++;}}
}
namespace App\Models {
    class Gateway {public static $fake;public static function where($k,$v){return new class{public function where($k,$v){return $this;}public function first(){return Gateway::$fake;}};}}
    #[\AllowDynamicProperties] class Transaction {public static $rows=[],$fail=false;public function save(){if(self::$fail)throw new \RuntimeException('synthetic ledger write failure');self::$rows[]=get_object_vars($this);}}

    #[\AllowDynamicProperties] class Deposit {public $saves=0;public function save(){$this->saves++;}}
    class Order {public static function create($data){return new \MemoryRecord($data+['id'=>123]);}}
    class OrderDetail {public static $inserted=[];public static function insert($rows){self::$inserted=$rows;}}

    class Code {
        public static $rows=[],$fail=false;
        public static function firstOrCreate($key,$extra) {
            if(self::$fail)throw new \RuntimeException('synthetic write failure');
            foreach(self::$rows as $r)if(array_intersect_assoc($r,$key)==$key)return $r;
            self::$rows[]=array_merge($key,$extra);
        }
        public static function where($field,$value){return new \ExportQuery($field,$value);}
    }
}
namespace {
    #[AllowDynamicProperties] class MemoryRecord {
        public $saves=0,$failSave=false;
        public function __construct($data=[]){foreach($data as $k=>$v)$this->$k=$v;}
        public function save(){$this->saves++;if($this->failSave)throw new RuntimeException('synthetic save failure');}
    }
    class StockCode extends MemoryRecord {
        public $deleted=false;
        public function delete(){$this->deleted=true;}
    }
    class StockService {
        public $rows,$cardRecord,$onRead=null;
        public function __construct($rows){$this->rows=$rows;$this->cardRecord=new MemoryRecord(['sell_count'=>0]);}
        public function codes(){return new StockQuery($this);}
        public function card(){return new class($this->cardRecord){public function __construct(public $r){} public function select($x){return $this;}public function first(){return $this->r;}};}
    }
    class StockQuery {
        public $active=null,$limit=PHP_INT_MAX;
        public function __construct(public $service){}
        public function where($field,$value){if($field!=='status')throw new RuntimeException('unmodeled filter');$this->active=$value;return $this;}
        public function take($qty){$this->limit=$qty;return $this;}
        public function get($fields){
            $snapshot=array_values(array_filter($this->service->rows,fn($r)=>!$r->deleted && $r->status==$this->active));
            $snapshot=array_slice($snapshot,0,$this->limit);
            if($this->service->onRead){$cb=$this->service->onRead;$this->service->onRead=null;$cb();}
            return new \Illuminate\Support\Collection($snapshot);
        }
    }
    class ExportQuery {
        public $filters=[];
        public function __construct($k,$v){$this->filters[$k]=$v;}
        public function where($k,$v){$this->filters[$k]=$v;return $this;}
        public function orderBy($k,$v){return $this;}
        public function get(){return new \Illuminate\Support\Collection(array_map(fn($r)=>(object)$r,array_values(array_filter(\App\Models\Code::$rows,fn($r)=>array_intersect_assoc($r,$this->filters)==$this->filters))));}
    }
    function route($name){return '/synthetic/'.$name;}
    function updateBalance($id,$amount,$type){if($GLOBALS['refundFail']??false)throw new RuntimeException('synthetic refund failure');$GLOBALS['refundBalance']+=$amount;}
    function strRandom(){static $i=0;return 'SYNTHETIC-'.++$i;}
    function auth(){return new class{public function id(){return 101;}public function guard($name){return $this;}public function user(){return $GLOBALS['adminUser']??null;}};}
    function request(){return new class{public function ip(){return '192.0.2.1';}};}
    function dispatch($job){$GLOBALS['dispatches'][]=get_class($job);}
    function collect($data){return new \Illuminate\Support\Collection($data);}
    function basicControl(){return (object)($GLOBALS['basic']??['date_time_format'=>'Y-m-d','base_currency'=>'USD','top_up'=>1,'card'=>1]);}
    function response(){return new class{public function json($data,$status=200){return ($GLOBALS['securityResponse']??false)?new \Symfony\Component\HttpFoundation\Response($data,$status):$data;}};}
    function redirect(){return new class{public function route($name){return new \Symfony\Component\HttpFoundation\Response('DENIED',302);}};}
    function title2snake($value){return strtolower(str_replace(' ','_',$value));}
    function now(){return new class{public function diffInSeconds($value){return $GLOBALS['elapsed']??1;}};}
    function code($length){return 'SYNTHETIC-NOT-A-REAL-CODE';}
    function dateTime($v,$format){return '2000-01-01';}
    function fixture($qty=1,$count=1,$paid=1){
        $rows=[];for($i=0;$i<$count;$i++)$rows[]=new StockCode(['id'=>$i+1,'passcode'=>'SYNTHETIC-'.$i,'status'=>1]);
        $service=new StockService($rows);
        $detail=new MemoryRecord(['qty'=>$qty,'detailable'=>$service,'card_codes'=>null,'stock_short'=>0,'status'=>0]);
        $order=new MemoryRecord(['orderDetails'=>[$detail],'payment_status'=>$paid,'status'=>0]);
        return [$order,$detail,$service];
    }
    $input=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR);
    // Inputs are read only from the pinned Git allowlist by the Python runner.
    foreach($input['sources'] as $source)eval(substr($source['source'],5));
    $checks=[];
    function checkCase($id,$issue,$expected,$actual){global $checks;$checks[]=compact('id','issue','expected','actual')+['result'=>$expected===$actual?'PASS_UNIT_PHP':'FAIL_UNIT_PHP'];}
    if($input['stage']==='A02'){
        [$o,$d,$s]=fixture(2,2);(new \App\Jobs\CodeSendBuyer($o))->handle();
        checkCase('delivery-exact-stock','Q03',[1,1,0,2,2],[$o->status,$d->status,$d->stock_short,count($d->card_codes),count(array_filter($s->rows,fn($r)=>$r->deleted))]);
        [$o,$d,$s]=fixture(2,1);(new \App\Jobs\CodeSendBuyer($o))->handle();
        checkCase('delivery-short-stock','Q03',[3,3,1,1],[$o->status,$d->status,$d->stock_short,count($d->card_codes)]);
        [$o,$d,$s]=fixture();$d->detailable=null;(new \App\Jobs\CodeSendBuyer($o))->handle();
        checkCase('missing-service-not-complete','M02-I03',false,$o->status===1);
        [$o,$d,$s]=fixture(1,2);$job=new \App\Jobs\CodeSendBuyer($o);$job->handle();$first=$d->card_codes->getArrayCopy();$job->handle();
        checkCase('retry-preserves-first-delivery','M02-I01',$first,$d->card_codes->getArrayCopy());
        [$o,$d,$s]=fixture(1,1,0);(new \App\Jobs\CodeSendBuyer($o))->handle();
        checkCase('unpaid-job-no-delivery','Q03',false,$s->rows[0]->deleted);
        [$a,$ad,$s]=fixture();[$b,$bd]=fixture();$bd->detailable=$s;$s->onRead=fn()=>(new \App\Jobs\CodeSendBuyer($b))->handle();
        (new \App\Jobs\CodeSendBuyer($a))->handle();
        checkCase('simulated-read-interleave-unique-code','M02-I02',false,$ad->card_codes->getArrayCopy()===$bd->card_codes->getArrayCopy());
        $scope=['codeable_type'=>'App\\Models\\CardService','codeable_id'=>987654];
        \App\Models\Code::$rows=[];$import=new \App\Imports\CodeImport($scope);
        $data=new \Illuminate\Support\Collection([['Code','Status'],['SYNTHETIC-IMPORT',1],['SYNTHETIC-IMPORT',0]]);
        $import->collection($data);checkCase('import-current-stock-deduplicated','M02-I04',[1,1],[count(\App\Models\Code::$rows),\App\Models\Code::$rows[0]['status']]);
        \App\Models\Code::$rows=[];\App\Models\Code::$fail=true;$returned=$import->collection($data);\App\Models\Code::$fail=false;
        checkCase('import-write-failure-signaled','A03-S04',false,$returned);
        \App\Models\Code::$rows=[array_merge($scope,['passcode'=>'SYNTHETIC-EXPORT','status'=>1,'created_at'=>'synthetic'])];
        $export=new \App\Exports\CodeExport($scope);$report=$export->collection()->getArrayCopy();
        checkCase('export-report-headings','A03-S05',['Code','Status','Created At'],$export->headings());
        \App\Models\Code::$rows=[];$import->collection(new \Illuminate\Support\Collection([$export->headings(),array_values($report[0])]));
        checkCase('export-import-numeric-active-contract','A03-S05',1,\App\Models\Code::$rows[0]['status']);
    }
    if($input['stage']==='A03'){
        foreach([\App\Models\CardService::class,\App\Models\TopUpService::class] as $class){
            foreach([['percent',10,25,'percentage',2.5],['flat',10,2,'flat',2.0],['zero',10,0,'flat',0.0],['full',10,100,'percentage',10.0],['unknown',10,5,'unknown',0.0]] as [$name,$price,$discount,$type,$expected]){
                $service=new $class();$service->price=$price;$service->discount=$discount;$service->discount_type=$type;
                checkCase($class.'-'.$name,'A03-S02',$expected,(float)$service->getDiscount());
            }
            foreach([['percentage',120],['flat',12]] as [$type,$discount]){
                $service=new $class();$service->price=10;$service->discount=$discount;$service->discount_type=$type;
                checkCase($class.'-net-nonnegative-'.$type,'A03-S02',true,($service->price-$service->getDiscount())>=0);
            }
        }
        $a=new \App\Models\CardService();$b=new \App\Models\TopUpService();
        foreach([$a,$b] as $service){$service->price=1;$service->discount=33.333;$service->discount_type='percentage';}
        checkCase('card-topup-discount-rounding-parity','A03-T03',(float)$a->getDiscount(),(float)$b->getDiscount());
        foreach([\App\Http\Requests\CardServiceRequest::class,\App\Http\Requests\TopUpServiceRequest::class] as $class){
            $rules=(new $class())->rules();
            checkCase($class.'-price-lower-bound','A03-S02',true,str_contains($rules['price'],'numeric|min:0'));
            checkCase($class.'-discount-upper-bound-present','A03-S02',true,str_contains($rules['discount'],'max:')||str_contains($rules['discount'],'lte:'));
        }
    }
    if(in_array($input['stage'],['A04','A05','A06'])){
        class OrderHarness {
            use \App\Traits\MakeOrder;
            public $ledger=0,$notifications=0,$campaignCalls=0,$failNotification=false;
            public function increaseCampaignSell($order):void{$this->campaignCalls++;}
            public function newTransaction($userId,$amount,$remark,$trxType='+',$transactionalId=null,$transactionalType=null):void{$this->ledger++;}
            public function notifyToAll($deposit):void{$this->notifications++;if($this->failNotification)throw new RuntimeException('synthetic notification failure');}
        }
        function paymentFixture($balance=10,$amount=3,$type='card'){
            $GLOBALS['dispatches']=[];
            $u=new MemoryRecord(['id'=>101,'balance'=>$balance]);
            $o=new MemoryRecord(['id'=>123,'user_id'=>101,'amount'=>$amount,'payment_status'=>0,'payment_method_id'=>null,'status'=>0,'order_for'=>$type,'coupon_id'=>0,'orderDetails'=>[]]);
            return [new OrderHarness(),$o,$u];
        }
    }
    if($input['stage']==='A04'){
        [$h,$o,$u]=paymentFixture();$r=$h->payByWallet($o,$u);
        checkCase('wallet-normal-payment','A02-P01',[true,7,1,1,1,2],[$r['status'],$u->balance,$o->payment_status,$h->ledger,$h->notifications,count($GLOBALS['dispatches'])]);
        [$h,$o,$u]=paymentFixture(2);$r=$h->payByWallet($o,$u);
        checkCase('wallet-insufficient-no-effects','A02-P01',[false,2,0,0],[$r['status'],$u->balance,$o->payment_status,count($GLOBALS['dispatches'])]);
        [$h,$o,$u]=paymentFixture();$h->payByWallet($o,$u);$h->payByWallet($o,$u);
        checkCase('wallet-paid-order-not-charged-again','A02-P01',7,$u->balance);
        [$h,$o,$u]=paymentFixture();$h->failNotification=true;$r=$h->payByWallet($o,$u);
        checkCase('notification-failure-propagates-status','A02-P01',false,$r['status']);
        checkCase('notification-failure-local-atomicity','A02-P01',[10,0],[$u->balance,$o->payment_status]);
        [$h,$o,$u]=paymentFixture();$o->coupon_id=9;$o->coupon=new MemoryRecord(['total_use'=>0]);
        $d=(object)['payment_method_id'=>-1];$h->orderCompleteAction($o,$d);$h->orderCompleteAction($o,$d);
        checkCase('completion-retry-ledger-once','A03-CA09',1,$h->ledger);
        checkCase('completion-retry-coupon-once','A03-CA09',1,$o->coupon->total_use);
        $h=new OrderHarness();$o=$h->orderCreate(12,'card',null,'API',(object)['id'=>202]);
        checkCase('order-api-snapshot','A04-O03',[202,12,0,0,'API'],[$o->user_id,$o->amount,$o->payment_status,$o->status,$o->order_interface]);
        $o=$h->orderCreate(12,'topup');checkCase('order-web-default-channel','A04-O03',[101,'WEB'],[$o->user_id,$o->order_interface]);
        $service=new class{public $id=77,$card_id=55,$name='synthetic',$image=null,$image_driver=null,$price=12;public function getDiscount(){return 2;}};
        $o->order_interface='WEB';$h->orderDetailsCreate($o,$service,'SyntheticService',[77=>4]);
        checkCase('order-detail-web-id-quantity','A04-O01',[4,12,2,55],array_map(fn($k)=>\App\Models\OrderDetail::$inserted[0][$k],['qty','price','discount','parent_id']));
        $o->order_interface='API';$h->orderDetailsCreate($o,$service,'SyntheticService',[6]);
        checkCase('order-detail-api-positional-quantity','A04-O01',6,\App\Models\OrderDetail::$inserted[0]['qty']);
    }
    $blocked=[];
    if($input['stage']==='A05'){
        $gate=new \App\Http\Middleware\CheckModuleApi();$request=new \Illuminate\Http\Request();$next=fn($r)=>'NEXT';
        $GLOBALS['basic']=['top_up'=>0];checkCase('disabled-module-denies-next','A05-P02',['status'=>'failed','message'=>'Module currently unreachable'],$gate->handle($request,$next,'top_up'));
        $GLOBALS['basic']=['top_up'=>1];checkCase('enabled-module-allows-next','A05-P02','NEXT',$gate->handle($request,$next,'top_up'));
        unset($GLOBALS['basic']);
        [$h,$o,$u]=paymentFixture(10,3,'topup');$r=$h->payByWallet($o,$u);
        checkCase('topup-payment-manual-pending-execution','A05-P01',[true,1,0,['App\\Jobs\\UserTrackingJob']],[$r['status'],$o->payment_status,$o->status,$GLOBALS['dispatches']]);
        [$h,$o,$u]=paymentFixture();$h->payByWallet($o,$u);
        checkCase('card-payment-dispatches-stock-job','A05-P01',true,in_array('App\\Jobs\\CodeSendBuyer',$GLOBALS['dispatches']));
        \Illuminate\Database\Eloquent\Model::$fakeRows=[];$import=new \App\Imports\TopUpServiceImport(555);
        $import->collection(new \Illuminate\Support\Collection([['name','price','discount','type','status'],['SYNTHETIC-SKU',10,0,'flat',1],['SYNTHETIC-SKU',20,0,'flat',1]]));
        checkCase('local-import-key-and-initial-price','A03-S04',[1,555,'SYNTHETIC-SKU',10],[count(\Illuminate\Database\Eloquent\Model::$fakeRows),...array_map(fn($k)=>\Illuminate\Database\Eloquent\Model::$fakeRows[0][$k],['top_up_id','name','price'])]);
        checkCase('import-as-price-sync-contract','A03-S04',20,\Illuminate\Database\Eloquent\Model::$fakeRows[0]['price']);
        foreach(['success','failure','timeout','unknown-response','retry-reconcile','multi-provider-fallback'] as $case)$blocked[]=['id'=>'provider-'.$case,'result'=>'NOT_RUN_MISSING_ADAPTER','issue'=>'A05-P01','requirement'=>'Actual provider adapter/request-response/status/mapping contract absent in reviewed fulfillment branch; do not invent a passing mock integration.'];
    }
    if($input['stage']==='A06'){
        class FinanceHarness extends \App\Services\BasicService {
            public $notifications=0;
            public function notifyToAll($deposit):void{$this->notifications++;}
            public function userPayoutNotify($payout):void{$this->notifications++;}
            public function sendMailSms(...$args){}public function userPushNotification(...$args){}public function userFirebasePushNotification(...$args){}
        }
        function fundFixture($status=0){
            \App\Models\Transaction::$rows=[];\App\Models\Transaction::$fail=false;
            $user=new MemoryRecord(['id'=>101,'balance'=>100]);
            $d=new MemoryRecord(['id'=>22,'status'=>$status,'depositable_type'=>null,'user'=>$user,'amount_in_base'=>10,'trx_id'=>'SYNTHETIC-REF','gateway'=>(object)['name'=>'synthetic']]);
            return [new FinanceHarness(),$d,$user];
        }
        foreach([0,2] as $status){[$h,$d,$u]=fundFixture($status);$h->preparePaymentUpgradation($d);checkCase('fund-eligible-status-'.$status,'A03-CA10',[1,110,1,1],[$d->status,$u->balance,count(\App\Models\Transaction::$rows),$h->notifications]);}
        foreach([1,3] as $status){[$h,$d,$u]=fundFixture($status);$h->preparePaymentUpgradation($d);checkCase('fund-ineligible-status-'.$status,'A03-CA10',100,$u->balance);}
        [$h,$d,$u]=fundFixture();$h->preparePaymentUpgradation($d);$h->preparePaymentUpgradation($d);
        checkCase('fund-sequential-repeat-once','A02-P01',[110,1],[$u->balance,count(\App\Models\Transaction::$rows)]);
        [$h,$d,$u]=fundFixture();$second=clone $d;$h->preparePaymentUpgradation($d);$h->preparePaymentUpgradation($second);
        checkCase('fund-simulated-stale-snapshots-once','A02-P01',110,$u->balance);
        [$h,$d,$u]=fundFixture();\App\Models\Transaction::$fail=true;$h->preparePaymentUpgradation($d);
        checkCase('fund-local-ledger-reconciliation-after-failure','A06-F03',true,$u->balance-100===array_sum(array_column(\App\Models\Transaction::$rows,'amount_in_base')));
        \App\Models\Transaction::$fail=false;$h->preparePaymentUpgradation($d);
        checkCase('fund-retry-repairs-missing-ledger','A03-CA10',1,count(\App\Models\Transaction::$rows));
        [$h,$d,$u]=fundFixture();$h->makeTransaction(101,10,'+','SYNTHETIC-REF','synthetic',22,'SyntheticDeposit',2);
        checkCase('ledger-preserves-reference-and-charge','A04-O07',['SYNTHETIC-REF',2],[\App\Models\Transaction::$rows[0]['trx_id']??null,\App\Models\Transaction::$rows[0]['charge']??null]);
        $GLOBALS['refundBalance']=100;$GLOBALS['refundFail']=false;
        $p=new MemoryRecord(['status'=>1,'user_id'=>101,'net_amount_in_base_currency'=>5,'id'=>33,'trx_id'=>'SYNTHETIC-PAYOUT','user'=>(object)[],'amount'=>5,'payout_currency_code'=>'USD']);
        $h->preparePayoutFail($p);$h->preparePayoutFail($p);
        checkCase('payout-failure-sequential-refund-once','A05-W03',[3,105],[$p->status,$GLOBALS['refundBalance']]);
        $p->status=1;$GLOBALS['refundBalance']=100;$GLOBALS['refundFail']=true;
        try{$h->preparePayoutFail($p);}catch(RuntimeException $e){}
        checkCase('payout-refund-failure-local-state','A05-W03',[1,100],[$p->status,$GLOBALS['refundBalance']]);$GLOBALS['refundFail']=false;
        foreach(['COMPLETED','PENDING','MALFORMED','WRONG_AMOUNT','WRONG_CURRENCY'] as $case){
            \Facades\App\Services\BasicService::$calls=0;
            $payload=['status'=>$case==='PENDING'?'PENDING':'COMPLETED','purchase_units'=>[['amount'=>['currency_code'=>$case==='WRONG_CURRENCY'?'EUR':'USD','value'=>$case==='WRONG_AMOUNT'?11:10]]]];
            \Facades\App\Services\BasicCurl::$reply=$case==='MALFORMED'?'not-json':json_encode($payload);
            $d=(object)['payable_amount'=>10,'payment_method_currency'=>'USD'];$g=(object)['environment'=>'sandbox','parameters'=>(object)['cleint_id'=>'SYNTHETIC','secret'=>'SYNTHETIC']];
            $r=\App\Services\Gateway\paypal\Payment::ipn(null,$g,$d,null,'SYNTHETIC-ORDER');
            checkCase('paypal-mock-'.$case,'D06',[$case==='COMPLETED'?'success':'error',$case==='COMPLETED'?1:0],[$r['status'],\Facades\App\Services\BasicService::$calls]);
        }
        \Facades\App\Services\BasicCurl::$fail=true;$outcome='no-result';
        try{$r=\App\Services\Gateway\paypal\Payment::ipn(null,$g,$d,null,'SYNTHETIC-ORDER');$outcome=$r['status'];}catch(Throwable $e){$outcome=get_class($e);}
        checkCase('paypal-timeout-structured-outcome','A05-G05',true,in_array($outcome,['error','unknown','pending']));$checks[count($checks)-1]['observed_outcome']=$outcome;
        class QuoteHarness {use \App\Traits\PaymentValidationCheck;}
        $info=(object)['name'=>'USD','conversion_rate'=>2,'percentage_charge'=>5,'fixed_charge'=>1,'min_limit'=>0,'max_limit'=>1000,'currency_symbol'=>'$'];
        $g=(object)['id'=>1,'status'=>1,'name'=>'synthetic','supported_currency'=>['USD'],'receivable_currencies'=>[$info],'currency_type'=>1];\App\Models\Gateway::$fake=$g;
        $q=new QuoteHarness();$r=$q->validationCheck(20,1,'USD');
        checkCase('quote-fees-currency-arithmetic','A04-O05',[true,2.0,22.0,10.0,1.0],[$r['status'],(float)$r['charge'],(float)$r['payable_amount'],(float)$r['payable_amount_baseCurrency'],(float)$r['charge_baseCurrency']]);
        $r=$q->validationCheck(20,1,'EUR');checkCase('quote-unsupported-currency','A04-O05',false,$r['status']);
        $info->max_limit=21;$r=$q->validationCheck(20,1,'USD');checkCase('quote-limit-includes-fees','A04-O05',false,$r['status']);$info->max_limit=1000;
        $g->currency_type=0;$info->conversion_rate=1;$info->percentage_charge=0;$info->fixed_charge=0;$r=$q->validationCheck(1.123456789,1,'USD');checkCase('quote-eight-decimal-amount','A06-F02',[8,1.12345679],[$r['currency_limit'],(float)$r['amount']]);$g->currency_type=1;$info->percentage_charge=5;$info->fixed_charge=1;
        $g->receivable_currencies=null;$r=$q->validationCheck(20,1,'USD');checkCase('quote-missing-config-structured-rejection','A04-O05',true,is_array($r)&&($r['status']??null)===false);
        $g->receivable_currencies=[$info];$info->conversion_rate=0;$outcome='no-result';try{$r=$q->validationCheck(20,1,'USD');$outcome=is_array($r)&&($r['status']??null)===false?'rejected':'accepted';}catch(Throwable $e){$outcome=get_class($e);}
        checkCase('quote-zero-rate-rejected-with-contract','A04-O05','rejected',$outcome);
        $blocked[]=['id'=>'all-adapter-callback-matrix','result'=>'NOT_RUN_FULL_GATEWAY_MATRIX','requirement'=>'PayPal subset only; remaining 44 Gateway and all 7 Payout adapters still require per-adapter mocks/signature/status/precision/timeout/reconcile tests.'];
    }
    if($input['stage']==='A07'){
        $GLOBALS['securityResponse']=true;$request=new \Illuminate\Http\Request();$next=fn($r)=>new \Symfony\Component\HttpFoundation\Response('NEXT');
        $guard=new \App\Http\Middleware\AdminAuthorizeMiddleware();
        foreach([['allowed',['catalog'],1,true],['denied',['other'],1,false],['empty-employee',[],1,false],['disabled-role',['catalog'],0,false],['missing-role',null,1,false]] as [$case,$permissions,$status,$expected]){
            $GLOBALS['adminUser']=(object)['role'=>$case==='missing-role'?null:(object)['permission'=>$permissions,'status'=>$status],'is_super_admin'=>false];
            $r=$guard->handle($request,$next,'catalog');checkCase('admin-policy-'.$case,'A07-S01',$expected,$r->payload==='NEXT');
        }
        class StatusHarness extends \App\Http\Middleware\CheckStatusApi {public $mail=0,$sms=0;public function verifyToMail(...$args){$this->mail++;}public function verifyToSms(...$args){$this->sms++;}}
        function statusUser($changes=[]){return new MemoryRecord($changes+['sms_verification'=>1,'email_verification'=>1,'status'=>1,'two_fa_verify'=>1,'sent_at'=>'synthetic-clock']);}
        $status=new StatusHarness();$GLOBALS['apiUser']=null;$r=$status->handle($request,$next);checkCase('api-guest-rejected','A07-S10',401,$r->status);
        foreach([['valid',[],1,true],['suspended',['status'=>0],1,false],['twofa-missing',['two_fa_verify'=>0],1,false],['email-cooldown',['email_verification'=>0],1,false],['sms-cooldown',['sms_verification'=>0],1,false],['email-expired-resend',['email_verification'=>0],61,false],['sms-expired-resend',['sms_verification'=>0],61,false]] as [$case,$changes,$elapsed,$expected]){
            $GLOBALS['apiUser']=statusUser($changes);$GLOBALS['elapsed']=$elapsed;$r=$status->handle($request,$next);checkCase('api-status-'.$case,'A07-S10',$expected,$r->payload==='NEXT');
        }
        checkCase('verification-notification-doubles-only','A07-S10',[1,1],[$status->mail,$status->sms]);
        $totp=new \App\Helpers\GoogleAuthenticator();$secret='GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';
        checkCase('totp-fixed-counter-vector','A07-S09','287082',$totp->getCode($secret,1));
        $valid=$totp->getCode($secret,100);checkCase('totp-valid-current-window','A07-S09',true,$totp->verifyCode($secret,$valid,1,100));
        checkCase('totp-expired-outside-window','A07-S09',false,$totp->verifyCode($secret,$totp->getCode($secret,97),1,100));
        checkCase('totp-invalid-length','A07-S09',false,$totp->verifyCode($secret,'12345',1,100));
        $url=$totp->getQRCodeGoogleUrl('synthetic-user',$secret,'synthetic-store');
        checkCase('totp-secret-not-in-external-qr-url','A07-S09',false,str_contains(urldecode($url),$secret)&&parse_url($url,PHP_URL_HOST)==='chart.googleapis.com');
        foreach(['session-regeneration-and-revocation','sanctum-token-issue-revoke-expiry','csrf-route-matrix','otp-reset-expiry-one-use','kyc-file-authorization','employee-impersonation-and-audit','all-resource-ownership','live-outbound-ownership-and-egress'] as $case)$blocked[]=['id'=>$case,'result'=>'NOT_RUN_INTEGRATION','requirement'=>'Needs complete synthetic app/schema/container/browser or network-denied lab; no real identities or services permitted.'];
    }
    $pass=count(array_filter($checks,fn($c)=>$c['result']==='PASS_UNIT_PHP'));
    echo json_encode(['stage'=>$input['stage'],'source_sha'=>$input['source_sha'],'php'=>PHP_VERSION,'checks'=>$checks,'blocked'=>$blocked,'pass'=>$pass,'fail'=>count($checks)-$pass,'limits'=>['Actual pinned class methods; DB/ORM/Excel/queue/HTTP/notification dependencies are memory doubles.','Simulated read interleaving is not a MySQL lock/race test. Fault injection is a unit contract, not real rollback.','No app bootstrap/autoload, .env, migration, seeder, queue worker, cron, live account, provider or payment.']],JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES),"\n";
    exit($pass===count($checks)?0:1);
}
