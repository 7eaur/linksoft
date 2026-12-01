# ADMIN-CARD-ORDER — عقد إدارة طلبات البطاقات
source_sha b405dd9107583929ea280e091a945f0ced4ccba8 | A02-N03 | PARTIAL / SOURCE_ONLY.
[التسجيل](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/routes/module/admin-module.php#L138-L159) ضمن admin prefix قابل للتخصيص، auth:admin/demo/permission:All Orders. تعريف مصدري وليس route:list حي. [القالب](../../05-pages/admin-card-orders-list.md) · [التفاصيل](../../05-pages/admin-card-order-detail.md).
| الاسم تحت admin.orderCard. | method/local URI | المدخلات والاستجابة |
|---|---|---|
| list | GET card/order/list | type=all/pending/complete/refund → -1/3/1/2؛ orders aggregation + status إلى view؛ إحصاءات للطلب المدفوع من نوع card ومقيدة بالحالة الحالية؛ pending aggregate يحسب 0 |
| listSearch | GET card/order/list/search | DataTables search.value/type (رقم أو -1)/name (UTR)/service (اسم التفاصيل)/filterStatus (all أو رقم)/filterDate (d/m/Y أو مدى)؛ Eloquent eager load user/gateway/orderDetails/detailable.card؛ JSON DataTables مع أعمدة order,date,card,total_amount,payment_method,user,status,action؛ rawColumns HTML؛ لا schema فعلي أو HTTP status مختبر |
| view | GET card/order/view | orderId=UTR؛ view تفاصيل ومستخدم وبوابة وعد طلبات؛ نطاق الحراس والبيانات ضمن D06 |
| codeSend | POST card/order/code-send | orderDetailsId/passcode[]؛ تحديث snapshot والنقص والحالة والإشعار؛ back flash نجاح/خطأ |
| complete | POST card/order/complete | orderId؛ حالة الطلب المؤهل 3 → 1 والتفاصيل والإشعار؛ back flash |
| cancel | POST card/order/cancel | orderId؛ حالة 3 → 2، رد إلى المحفظة وتسجيل معاملة وتفاصيل وإشعار؛ back flash |
[المتحكم L18–205](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/Module/CardOrderController.php#L18-L205) و[L207–342](https://github.com/7eaur/linksoft/blob/b405dd9107583929ea280e091a945f0ced4ccba8/project/project/app/Http/Controllers/Admin/Module/CardOrderController.php#L207-L342). listSearch يعيد اسم/صورة المستخدم ورابط الحساب، بطاقات مصغرة ومعلومات المنتج في modal، وطرق الدفع والحالات والأفعال. مصطلحات النتيجة لا تثبت سلامة البيانات أو كل حدود DataTables؛ request validation/نطاق البحث والحد الأدنى من البيانات وexceptions ضمن A07/A12. لا تفاصيل استغلال، لا بيانات فعلية. إجراءات التعديل موثقة مسبقًا A02-N01، لا تكرار.
