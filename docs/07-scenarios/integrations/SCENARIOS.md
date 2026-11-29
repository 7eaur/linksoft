# سيناريوهات التكامل — T4 / PARTIAL
المصدر d166a513988abce8b705de057665f63a3fe04e70 | 2026-11-29 UTC.

## T4-SC-VERIFY — التحقق من الحساب
الممثل: مستخدم مصادق عليه؛ trigger: إدخال رمز أو طلب إعادة إرساله. routes/api.php:55–62 → VerificationController:18–148 → ApiValidation / Notify / Google2FA → User save → cache invalidation. نجاح التحقق يرفع علم القناة؛ البريد والهاتف يمسحان بيانات الرمز. الفشل يعيد failed؛ لا إثبات لواجهة العميل. اختبار معزول مطلوب للرمز الخاطئ والمنتهي وإعادة الإرسال وتعدد القنوات؛ لا رسائل حية.

```mermaid
sequenceDiagram
 participant C as API client
 participant V as VerificationController
 participant U as User
 participant N as Notify
 C->>V: verification request
 V->>U: check authenticated user and code
 alt valid
 V->>U: save verification state
 V-->>C: success
 else invalid
 V-->>C: failed
 end
 opt resend
 V->>U: update code metadata
 V->>N: verification notification
 V-->>C: result
 end
```
