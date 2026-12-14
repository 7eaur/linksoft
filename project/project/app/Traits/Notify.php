<?php

namespace App\Traits;

use App\Events\AdminNotification;
use App\Events\UserNotification;
use App\Mail\SendMail;
use App\Models\Admin;
use App\Models\FireBaseToken;
use App\Models\InAppNotification;
use App\Models\ManualSmsConfig;
use App\Models\NotificationSettings;
use App\Models\NotificationTemplate;
use App\Models\SmsControl;
use App\Services\FirebaseNotificationTransport;
use Google\Auth\CredentialsLoader;
use Google\Auth\Middleware\AuthTokenMiddleware;
use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Facades\App\Services\BasicCurl;
use Facades\App\Services\SMS\BaseSmsService;


trait Notify
{
    protected function renderNotificationText(?string $text, array $params): string
    {
        $replacements = [];
        foreach ($params as $key => $value) {
            $replacements['[[' . $key . ']]'] = (string) $value;
            $replacements['{{' . $key . '}}'] = (string) $value;
        }

        return strtr($text ?? '', $replacements);
    }

    private function localizedDeliveryBody(?NotificationTemplate $template, string $channel, array $params): ?string
    {
        if (!$template || empty($template->status[$channel])) {
            return null;
        }

        $body = $this->renderNotificationText($template->{$channel}, $params);

        return trim($body) === '' ? null : $body;
    }

    private function renderNotificationSubject(?string $subject, array $params): string
    {
        return preg_replace('/[\r\n]+/', ' ', $this->renderNotificationText($subject, $params));
    }

    private function localizedEmailLayout(?string $html, ?NotificationTemplate $template): string
    {
        if (($template?->deliveryLocale() ?? 'ar') !== 'ar') {
            return $html ?? '';
        }

        return strtr($html ?? '', [
            'Hello [[name]],' => 'مرحبًا [[name]]،',
            'Sincerely, Team&nbsp; Bug Finder' => 'مع التحية، فريق المتجر',
            '2024 ©  All Right Reserved' => '© 2024 جميع الحقوق محفوظة',
        ]);
    }

    public function sendMailSms($user, $templateKey, $params = [], $subject = null, $requestMessage = null)
    {

        $this->mail($user, $templateKey, $params, $subject, $requestMessage);
        $this->sms($user, $templateKey, $params, $requestMessage = null);
    }

    public function mail($user, $templateKey = null, $params = [], $subject = null, $requestMessage = null)
    {
        try {
            $basic = basicControl();

            $notificationPermission = NotificationSettings::where('notifyable_id',$user->id)->first();


            if ($notificationPermission && $notificationPermission->template_email_key){
                if (!in_array($templateKey, $notificationPermission->template_email_key)) {
                    return false;
                }
            }

            if ($basic->email_notification != 1) {
                return false;
            }

            $templateObj = NotificationTemplate::forRecipient($templateKey, 0, $user->language_id);
            $email_body = $this->localizedEmailLayout($basic->email_description, $templateObj);

            $message = str_replace("[[name]]", $user->username, $email_body);

            if (!$templateObj && $subject == null) {
                return false;
            } else {
                if ($templateObj) {
                    $message = str_replace("[[message]]", $templateObj->email, $message);
                    if (empty($message)) {
                        $message = $email_body;
                    }
                    $message = $this->renderNotificationText($message, $params);
                } else {
                    $message = str_replace("[[message]]", $requestMessage, $message);
                }
            }

            $subject = $this->renderNotificationSubject($subject ?? $templateObj?->subject, $params);
            $email_from = $basic->sender_email;

            Mail::to($user)->queue((new SendMail($email_from, $subject, $message))->locale($templateObj?->deliveryLocale() ?? 'ar'));
        } catch (\Exception $exception) {
            return true;
        }
    }

    public function sms($user, $templateKey, $params = [], $requestMessage = null)
    {
        $basic = basicControl();

        $notificationPermission = NotificationSettings::where('notifyable_id',$user->id)->first();


        if ($notificationPermission && $notificationPermission->template_sms_key){
            if (!in_array($templateKey, $notificationPermission->template_sms_key)) {
                return false;
            }
        }


        if ($basic->sms_notification != 1) {
            return false;
        }

        $smsControl = ManualSmsConfig::firstOrCreate();

        $templateObj = NotificationTemplate::forRecipient($templateKey, 0, $user->language_id);
        $template = $this->localizedDeliveryBody($templateObj, 'sms', $params);
        if ($template === null) {
            return false;
        }

        if (config('SMSConfig.default') == 'manual') {

            $paramData = is_null($smsControl->param_data) ? [] : json_decode($smsControl->param_data, true);
            $paramData = http_build_query($paramData);
            $actionUrl = $smsControl->action_url;
            $actionMethod = $smsControl->action_method;
            $formData = is_null($smsControl->form_data) ? [] : json_decode($smsControl->form_data, true);

            $headerData = is_null($smsControl->header_data) ? [] : json_decode($smsControl->header_data, true);
            if ($actionMethod == 'GET') {
                $actionUrl = $actionUrl . '?' . $paramData;
            }

            $formData = recursive_array_replace("[[receiver]]", $user->phone, recursive_array_replace("[[message]]", $template, $formData));

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $actionUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => $actionMethod,
                CURLOPT_POSTFIELDS => http_build_query($formData),
                CURLOPT_HTTPHEADER => $headerData,
            ));

            $response = curl_exec($curl);
            curl_close($curl);
            return $response;
        } else {
            BaseSmsService::sendSMS($user->phone_code . $user->phone, $template);
            return true;
        }
    }


    public function verifyToMail($user, $templateKey = null, $params = [], $subject = null, $requestMessage = null)
    {
        $basic = basicControl();
        if ($basic->email_verification != 1) {
            return false;
        }

        $templateObj = NotificationTemplate::forRecipient($templateKey, 0, $user->language_id);
        $email_body = $this->localizedEmailLayout($basic->email_description, $templateObj);

        if (!$templateObj) {
            return 0;
        }

        if (!$templateObj->status['mail']) {
            return false;
        }

        $message = str_replace("[[name]]", $user->username, $email_body);

        if (!$templateObj && $subject == null) {
            return false;
        } else {
            if ($templateObj) {
                $message = str_replace("[[message]]", $templateObj->email, $message);
                if (empty($message)) {
                    $message = $email_body;
                }
                $message = $this->renderNotificationText($message, $params);
            } else {
                $message = str_replace("[[message]]", $requestMessage, $message);
            }
        }

        $subject = $this->renderNotificationSubject($subject ?? $templateObj?->subject, $params);
        $email_from = ($templateObj) ? $templateObj->email_from : $basic->sender_email;

        Mail::to($user)->send((new SendMail($email_from, $subject, $message))->locale($templateObj?->deliveryLocale() ?? 'ar'));
    }

    public function verifyToSms($user, $templateKey, $params = [], $requestMessage = null)
    {

        $basic = basicControl();
        if ($basic->sms_verification != 1) {
            return false;
        }

        $smsControl = ManualSmsConfig::firstOrCreate(['id' => 1]);
        $templateObj = NotificationTemplate::forRecipient($templateKey, 0, $user->language_id);


        if (!$templateObj || $templateObj->status['sms'] == 0) {
            return false;
        }


        if (!$templateObj && $requestMessage == null) {
            return false;
        } else {
            if ($templateObj) {
                $template = $templateObj->sms;
                $template = $this->renderNotificationText($template, $params);
            } else {
                $template = $requestMessage;
            }
        }

        if (config('SMSConfig.default') == 'manual') {

            $paramData = is_null($smsControl->param_data) ? [] : json_decode($smsControl->param_data, true);
            $paramData = http_build_query($paramData);
            $actionUrl = $smsControl->action_url;
            $actionMethod = $smsControl->action_method;
            $formData = is_null($smsControl->form_data) ? [] : json_decode($smsControl->form_data, true);

            $headerData = is_null($smsControl->header_data) ? [] : json_decode($smsControl->header_data, true);
            if ($actionMethod == 'GET') {
                $actionUrl = $actionUrl . '?' . $paramData;
            }

            $formData = recursive_array_replace("[[receiver]]", $user->phone, recursive_array_replace("[[message]]", $template, $formData));

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $actionUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => $actionMethod,
                CURLOPT_POSTFIELDS => http_build_query($formData),
                CURLOPT_HTTPHEADER => $headerData,
            ));

            $response = curl_exec($curl);
            curl_close($curl);
            return $response;
        } else {
            BaseSmsService::sendSMS($user->phone_code . $user->phone, $template);
            return true;
        }
    }

    public function userFirebasePushNotification($user, $templateKey, $params = [], $action = null)
    {
        try {
            $basic = basicControl();
            $notify = config('firebase', []);
            $permission = NotificationSettings::where('notifyable_id', $user->id)->first();
            if ($permission && $permission->template_push_key && !in_array($templateKey, $permission->template_push_key)) {
                return false;
            }
            if (!$basic->push_notification || empty($notify['projectId'])
                || (empty($notify['user_foreground']) && empty($notify['user_background']))) {
                return false;
            }

            $template = NotificationTemplate::forRecipient($templateKey, 0, $user->language_id);
            $body = $this->localizedDeliveryBody($template, 'push', $params);
            if ($body === null) {
                return false;
            }

            $tokens = $user->fireBaseToken()->latest()->pluck('token')->filter()->unique();
            $payloads = $tokens->map(fn ($token) => ['message' => [
                'token' => $token,
                'notification' => ['title' => $template->name . ' · ' . $basic->site_title, 'body' => $body],
                'data' => [
                    'foreground' => (string) ($notify['user_foreground'] ?? 0),
                    'background' => (string) ($notify['user_background'] ?? 0),
                    'click_action' => (string) $action,
                    'redirect' => 'notification',
                ],
            ]])->values()->all();
            if ($payloads !== []) {
                app(FirebaseNotificationTransport::class)->send((string) $notify['projectId'], $payloads);
            }
        } catch (\Exception $e) {
            return 0;
        }
    }

    public function userPushNotification($user, $templateKey, $params = [], $action = [])
    {


        try {

            $basic = basicControl();

            $notificationPermission = NotificationSettings::where('notifyable_id',$user->id)->first();


            if ($notificationPermission && $notificationPermission->template_in_app_key){
                if (!in_array($templateKey, $notificationPermission->template_in_app_key)) {
                    return false;
                }
            }

            if ($basic->in_app_notification != 1) {
                return false;
            }

            $templateObj = NotificationTemplate::forRecipient($templateKey, 0, $user->language_id);

            $body = $this->localizedDeliveryBody($templateObj, 'in_app', $params);
            if ($body === null) {
                return false;
            }

            $action['text'] = $body;

            $inAppNotification = new InAppNotification();
            $inAppNotification->description = $action;
            $user->inAppNotification()->save($inAppNotification);
            event(new UserNotification($inAppNotification, $user->id));

        } catch (\Exception $e) {
            return 0;
        }

    }

    public function adminFirebasePushNotification($templateKey, $params = [], $action = null)
    {
        try {
            $basic = basicControl();
            $notify = config('firebase', []);
            if (!$basic->push_notification || empty($notify['projectId'])) {
                return false;
            }

            $template = NotificationTemplate::forRecipient($templateKey, 1);
            $body = $this->localizedDeliveryBody($template, 'push', $params);
            if ($body === null) {
                return false;
            }

            $tokens = FireBaseToken::where('tokenable_type', (new Admin())->getMorphClass())->pluck('token')->filter()->unique();
            $payloads = $tokens->map(fn ($token) => ['message' => [
                'token' => $token,
                'notification' => ['title' => $template->name . ' · ' . $basic->site_title, 'body' => $body],
                'data' => [
                    'foreground' => (string) ($notify['admin_foreground'] ?? 0),
                    'background' => (string) ($notify['admin_background'] ?? 0),
                    'click_action' => (string) $action,
                    'redirect' => 'notification',
                ],
            ]])->values()->all();
            if ($payloads !== []) {
                app(FirebaseNotificationTransport::class)->send((string) $notify['projectId'], $payloads);
            }
        } catch (\Exception $e) {
            return 0;
        }
    }

    public function adminPushNotification($templateKey, $params = [], $action = [])
    {


        try {
            $basic = basicControl();
            if ($basic->in_app_notification != 1) {
                return false;
            }

            $templateObj = NotificationTemplate::forRecipient($templateKey, 1);

            $body = $this->localizedDeliveryBody($templateObj, 'in_app', $params);
            if ($body === null) {
                return false;
            }
            $action['text'] = $body;

            $admins = Admin::all();
            foreach ($admins as $admin) {
                $inAppNotification = new InAppNotification();
                $inAppNotification->description = $action;
                $admin->inAppNotification()->save($inAppNotification);
                event(new AdminNotification($inAppNotification, $admin->id));
            }
        } catch (\Exception $e) {

            return 0;
        }
    }

    public function adminMail($templateKey = null, $params = [], $subject = null, $requestMessage = null)
    {
        $basic = basicControl();

        if ($basic->email_notification != 1) {
            return false;
        }

        $templateObj = NotificationTemplate::forRecipient($templateKey, 1);
        $email_body = $this->localizedEmailLayout($basic->email_description, $templateObj);
        if (!$templateObj){
            return false;
        }
        if (!$templateObj->status['mail']) {
            return false;
        }

        $message = $email_body;
        if ($templateObj) {
            $message = str_replace("[[message]]", $templateObj->email, $message);

            if (empty($message)) {
                $message = $email_body;
            }
            $message = $this->renderNotificationText($message, $params);
        } else {
            $message = str_replace("[[message]]", $requestMessage, $message);
        }

        $subject = $this->renderNotificationSubject($subject ?? $templateObj?->subject, $params);
        $email_from = $basic->sender_email;
        $admins = Admin::all();
        foreach ($admins as $admin) {
            $recipientMessage = str_replace("[[name]]", $admin->username, $message);
            Mail::to($admin)->queue((new SendMail($email_from, $subject, $recipientMessage))->locale($templateObj?->deliveryLocale() ?? 'ar'));
        }
    }
    public function sendRealTimeMessageThrowFirebase($user, $message, $chatUId): void
    {
        $notify = config('firebase');
        $users = $user->fireBaseToken()->get();

        try {
            $auth = CredentialsLoader::makeCredentials(
                ['https://www.googleapis.com/auth/cloud-platform'],
                json_decode(file_get_contents(base_path(getFirebaseFileName())), true)
            );
            $stack = HandlerStack::create();
            $middleware = new AuthTokenMiddleware($auth);
            $stack->push($middleware);
            $client = new Client(['handler' => $stack]);

            foreach ($users as $user) {
                try {
                    $data = [
                        'message' => [
                            'token' => $user->token,
                            'notification' => [
                                'title' => "Chatting",
                                'body' => json_encode($message),
                            ],
                            'data' => [
                                'chat_uid' => $chatUId,
                                'redirect' => 'chat',
                            ],
                        ],
                    ];


                    $url = 'https://fcm.googleapis.com/v1/projects/' . $notify['projectId'] . '/messages:send';
                    $response = $client->post($url, [
                        'headers' => [
                            'Authorization' => 'Bearer ' . $auth->fetchAuthToken()['access_token'],
                            'Content-Type' => 'application/json',
                        ],
                        'json' => $data,
                    ]);
                } catch (\Exception $e) {
                    continue;
                }
            }
        } catch (\Exception $e) {

        }
    }
}
