<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\NotificationTemplate;
use Illuminate\Http\Request;
use App\Services\LocalizationService;
use App\Services\LocalizedNotificationEditor;
use Facades\App\Services\BasicService;

class NotificationTemplateController extends Controller
{

    public function defaultTemplate(Request $request)
    {
        $basicControl = basicControl();
        if ($request->isMethod('get')) {
            return view('admin.notification_templates.email_template.default', ['basicControl' => $basicControl]);
        } elseif ($request->isMethod('post')) {

            $request->validate([
                'sender_email' => 'required|email:rfc,dns',
                'sender_email_name' => 'required|string|max:100',
                'email_description' => 'required|string',
            ]);

            try {
                $basicControl->update([
                    'sender_email' => $request->sender_email,
                    'sender_email_name' => $request->sender_email_name,
                    'email_description' => $request->email_description
                ]);

                $env = [
                    'MAIL_FROM_ADDRESS' => $request->sender_email,
                    'MAIL_FROM_NAME' => '"' . $request->sender_email_name . '"'
                ];

                BasicService::setEnv($env);
                return back()->with('success', 'Default email template updated successfully.');
            } catch (\Exception $e) {
                return back()->with('error', $e->getMessage());
            }
        }
    }

    public function emailTemplates()
    {
        $emailTemplates = NotificationTemplate::select('id', 'language_id', 'name', 'template_key', 'notify_for', 'status')->orderBy('id')->get()->unique(fn ($row) => json_encode([$row->template_key, $row->notify_for]));
        return view('admin.notification_templates.email_template.index', ['emailTemplates' => $emailTemplates]);
    }

    public function editEmailTemplate($id)
    {
        try {
            $data['languages'] = Language::whereIn('short_name', LocalizationService::CORE)->orderBy('short_name')->get(['id', 'name']);
            $data["template"] = NotificationTemplate::where('id', $id)->firstOr(function () {
                throw new \Exception('Email template is not available.');
            });

            $templateKey = $data["template"]->template_key;
            $templates = NotificationTemplate::where('template_key', $templateKey)->where('notify_for', $data['template']->notify_for)->orderByDesc('id')->get()->keyBy('language_id');
            return view('admin.notification_templates.email_template.edit', $data, compact('templates'));

        } catch (\Exception $exception) {
            return back()->with('alert', $exception->getMessage());
        }
    }

    public function updateEmailTemplate(Request $request, $id, $language_id, LocalizedNotificationEditor $editor)
    {
        $editor->save($request, (int) $id, (int) $language_id, 'email');

        return back()->with('success', __('Email template has been updated successfully.'))->withInput(['language_id' => $language_id]);
    }


    public function smsTemplates()
    {
        $smsTemplates = NotificationTemplate::select('id', 'language_id', 'name', 'template_key', 'notify_for', 'status')->orderBy('id')->get()->unique(fn ($row) => json_encode([$row->template_key, $row->notify_for]));
        return view('admin.notification_templates.sms_template.index', compact('smsTemplates'));
    }

    public function editSmsTemplate($id)
    {
        try {
            $data['languages'] = Language::whereIn('short_name', LocalizationService::CORE)->orderBy('short_name')->get(['id', 'name']);
            $data['template'] = NotificationTemplate::where('id', $id)->firstOr(function () {
                throw new \Exception('SMS template is not available.');
            });

            $templateKey = $data['template']->template_key;
            $data['templates'] = NotificationTemplate::where('template_key', $templateKey)->where('notify_for', $data['template']->notify_for)->orderByDesc('id')->get()->keyBy('language_id');
            return view('admin.notification_templates.sms_template.edit', $data);
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function updateSmsTemplate(Request $request, $id, $language_id, LocalizedNotificationEditor $editor)
    {
        $editor->save($request, (int) $id, (int) $language_id, 'sms');

        return back()->with('success', __('SMS template has been updated successfully.'))->withInput(['language_id' => $language_id]);
    }


    public function inAppNotificationTemplates()
    {
        $templates = NotificationTemplate::select('id', 'language_id', 'name', 'template_key', 'notify_for', 'status')->orderBy('id')->get()->unique(fn ($row) => json_encode([$row->template_key, $row->notify_for]));
        return view('admin.notification_templates.in_app_notification_template.index', compact('templates'));
    }

    public function editInAppNotificationTemplate($id)
    {
        try {
            $languages = Language::whereIn('short_name', LocalizationService::CORE)->orderBy('short_name')->get(['id', 'name']);
            $template = NotificationTemplate::where('id', $id)->firstOr(function () {
                throw new \Exception('In-app template is not available.');
            });

            $templateKey = $template->template_key;
            $templates = NotificationTemplate::where('template_key', $templateKey)->where('notify_for', $template->notify_for)->orderByDesc('id')->get()->keyBy('language_id');
            return view('admin.notification_templates.in_app_notification_template.edit', compact('template', 'languages', 'templates'));
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function updateInAppNotificationTemplate(Request $request, $id, $language_id, LocalizedNotificationEditor $editor)
    {
        $editor->save($request, (int) $id, (int) $language_id, 'in_app');

        return back()->with('success', __('In App Notification template has been updated successfully.'))->withInput(['language_id' => $language_id]);
    }


    public function pushNotificationTemplates()
    {
        $templates = NotificationTemplate::select('id', 'language_id', 'name', 'template_key', 'notify_for', 'status')->orderBy('id')->get()->unique(fn ($row) => json_encode([$row->template_key, $row->notify_for]));
        return view('admin.notification_templates.push_notification_template.index', compact('templates'));
    }

    public function editPushNotificationTemplate($id)
    {
        try {
            $languages = Language::whereIn('short_name', LocalizationService::CORE)->orderBy('short_name')->get(['id', 'name']);
            $template = NotificationTemplate::where('id', $id)->firstOr(function () {
                throw new \Exception('Push template is not available.');
            });
            $templateKey = $template->template_key;
            $templates = NotificationTemplate::where('template_key', $templateKey)->where('notify_for', $template->notify_for)->orderByDesc('id')->get()->keyBy('language_id');
            return view('admin.notification_templates.push_notification_template.edit', compact('template', 'languages', 'templates'));
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function updatePushNotificationTemplate(Request $request, $id, $language_id, LocalizedNotificationEditor $editor)
    {
        $editor->save($request, (int) $id, (int) $language_id, 'push');

        return back()->with('success', __('Push Notification template has been updated successfully.'))->withInput(['language_id' => $language_id]);
    }


}
