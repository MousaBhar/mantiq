# منطق (Mantiq) — منصة تعليمية ثنائية اللغة

منصة تعلّم إلكتروني مبنية على **Laravel 13** تعمل بالعربية والإنجليزية (RTL/LTR)، وتحتوي على دورات ودروس فيديو (يوتيوب) واختبارات ومراجعة متباعدة وشهادات PDF تلقائية بباركود وQR، ودفع محلي لفلسطين، ومساعد ذكي، وواجهة API للتطبيق، وتطبيق ويب قابل للتثبيت على الجوال (PWA).

> **English quick start:** `composer install && cp .env.example .env && php artisan key:generate && php artisan migrate --seed && php artisan storage:link && php artisan serve` → open http://127.0.0.1:8000. Set `MANTIQ_SEED_DEMO=true` and `DEMO_PASSWORD="..."` in `.env` before seeding to get demo admin/teacher/student accounts.

---

## 1) المزايا

| الميزة | التفاصيل |
|---|---|
| **اللغتان** | عربي/إنجليزي بزر تبديل (RTL/LTR تلقائي). الواجهة عبر `lang/ar.json`، والمحتوى (عنوان/وصف/شرح الدرس) بحقول عربية منفصلة من لوحة الأدمن. |
| **الدورات** | مساران (تقني/أعمال)، تصنيفات، مستويات، معاينة مجانية لدروس محددة، بحث، بودكاست. |
| **الفيديو** | روابط يوتيوب (فيديو أو قائمة تشغيل) أو Vimeo تُضمَّن بوضع الخصوصية المحسّن. |
| **الاختبارات** | اختبار بعد كل درس بنتيجة ومراجعة الإجابات، ومراجعة متباعدة يومية. |
| **الشهادات** | تُصدر **تلقائياً** عند إكمال كل دروس الدورة. PDF (عربي أو إنجليزي) يحمل **QR + باركود Code128** يفتحان صفحة تحقق عامة `/verify/{code}`. |
| **الدفع** | حوالة بنكية، جوال باي، بال باي، ريفلكت، نقدي ← إدخال رقم العملية/رفع الإيصال ← موافقة الأدمن ← فتح الدورة فوراً + إشعار للطالب. جاهز لإضافة بوابة أونلاين (انظر القسم 5). |
| **المعلّم** | لوحة لمتابعة الطلاب وتقدّمهم وإرسال دعوات. |
| **الأدمن** | إدارة التصنيفات والدورات والدروس والأسئلة والمستخدمين والأدوار والطلبات. |
| **المساعد الذكي** | يعمل مباشرة بدون مفاتيح (`local`)، أو عبر Anthropic/OpenAI. |
| **الجوال** | تصميم متجاوب + PWA + REST API (`/api`) عبر Sanctum. |
| **الأمان** | تشفير كلمات المرور، حماية CSRF، تحديد معدّل الطلبات، رؤوس أمان، إيصالات الدفع خاصة بالأدمن. |

## 2) التشغيل على جهازك

المتطلبات: **PHP 8.3+** (مع `gd`, `mbstring`, `intl`, `zip`, `pdo_sqlite`)، **Composer**. (Node اختياري: الملفات المبنية موجودة في `public/build`.)

```bash
composer install
cp .env.example .env
php artisan key:generate
```

افتح `.env` وللتجربة المحلية غيّر: `APP_ENV=local`, `APP_DEBUG=true`, `APP_URL=http://127.0.0.1:8000`, `SESSION_SECURE_COOKIE=false`,
وفعّل الحسابات التجريبية: `MANTIQ_SEED_DEMO=true` و `DEMO_PASSWORD="كلمة-سر-من-12-حرفاً"` (ضع القيمة بين علامتي اقتباس إن احتوت `#`).

```bash
touch database/database.sqlite      # (Windows: type nul > database\database.sqlite)
php artisan migrate --seed          # ينشئ الجداول + دورات جاهزة بالعربية والإنجليزية بفيديوهات يوتيوب
php artisan storage:link
php artisan serve
```

الحسابات التجريبية (عند تفعيل `MANTIQ_SEED_DEMO`): `admin@mantiq.test` · `teacher@mantiq.test` · `student@mantiq.test` بكلمة `DEMO_PASSWORD`.
**لا تفعّل هذا الخيار في الإنتاج.** أنشئ الأدمن الحقيقي كما في القسم 3.

لتعديل التصميم: `npm install && npm run dev` ثم `npm run build` قبل الإطلاق.

الاختبارات: `composer test`.

## 3) الإطلاق (Production)

### الخيار أ — Docker (الأسهل)
```bash
cp .env.example .env        # عدّل APP_URL وبيانات الدفع والبريد
docker compose up -d --build
```
يعمل على `http://localhost:8080`؛ يشغّل الـ migrations تلقائياً ويضيف الدورات الجاهزة. البيانات محفوظة في volume اسمه `mantiq_storage`.
خلف Nginx/Cloudflare مع HTTPS: يكفي توجيه الدومين إلى المنفذ 8080.

### الخيار ب — استضافة تقليدية (VPS / cPanel)
1. ارفع المشروع، شغّل `composer install --no-dev --optimize-autoloader`.
2. اجعل **Document Root** هو مجلد `public/` .
3. أنشئ `.env` من `.env.example` (APP_ENV=production, APP_DEBUG=false, APP_URL=https://دومينك).
4. نفّذ:
```bash
php artisan key:generate
php artisan migrate --force --seed
php artisan storage:link
php artisan config:cache && php artisan route:cache && php artisan view:cache
chmod -R ug+rw storage bootstrap/cache
```
5. (اختياري) عامل الطوابير: `php artisan queue:work --tries=3` عبر Supervisor.

### إنشاء حساب الأدمن الحقيقي
```bash
php artisan mantiq:make-admin you@example.com --name="اسمك"     # يطلب كلمة السر
```
(إن كان البريد مسجّلاً مسبقاً يرقّيه إلى أدمن.)

### قائمة فحص قبل الإطلاق
- [ ] `APP_DEBUG=false` و `APP_ENV=production` و `APP_URL` الصحيح بـ **https** (رابط QR في الشهادة يعتمد عليه).
- [ ] بريد SMTP حقيقي (`MAIL_MAILER=smtp`) لتعمل «نسيت كلمة المرور».
- [ ] ملأتَ أرقام حسابات الدفع في `.env` (PAY_*).
- [ ] شغّلتَ `php artisan mantiq:check-videos` للتأكد أن كل روابط الفيديو تعمل.
- [ ] راجعتَ صفحتي الشروط والخصوصية في `resources/views/pages/` وعدّلتهما بما يناسب جهتك القانونية.
- [ ] نسخ احتياطي دوري لمجلد `storage/` وقاعدة البيانات.

## 4) الفيديوهات والمحتوى

- من لوحة الأدمن ← **المحتوى** ← الدورة ← **الدروس** ← أضف/عدّل الدرس والصق رابط يوتيوب (فيديو أو `playlist?list=`).
- الدورات الجاهزة (`database/seeders/data/*.php`) تستخدم فيديوهات يوتيوب عامة مضمَّنة (غير مستضافة عندنا). الفيديوهات ملك لأصحابها، والتضمين الرسمي مسموح، لكن **تحقق دائماً** بتشغيل:
```bash
php artisan mantiq:check-videos          # يفحص كل الروابط عبر oEmbed
php artisan mantiq:check-videos --fix    # يفرّغ روابط الدروس غير المتاحة
```
- لإضافة دورة جديدة بالجملة انسخ مدخلاً في `database/seeders/data/catalog_tech.php` أو `catalog_business.php` ثم `php artisan db:seed --class=CatalogSeeder` (آمن للتكرار).

## 5) الدفع في فلسطين

الإعداد من `.env` فقط (`PAY_*`). تظهر وسيلة الدفع في صفحة الشراء **فقط** إن كان رقم حسابها مملوءاً.
1. الطالب يحوّل المبلغ ويُدخل رقم العملية و/أو يرفع صورة الإيصال (تُخزَّن خاصة).
2. الأدمن يراجع من **الطلبات** ثم يعتمد أو يرفض (مع سبب).
3. عند الاعتماد: يُفتح الكورس للطالب فوراً ويصله إشعار.

**ربط بوابة دفع إلكترونية (بطاقات/محافظ بـ API):** أنشئ كلاساً يطبّق `App\Services\Payments\Contracts\PaymentGateway` وسجّله في `PaymentManager::gateway()` ثم ضع `PAYMENT_DRIVER=اسمك`. بوابات مثل PalPay/Jawwal Pay تتطلب **عقد تاجر وبيانات اعتماد من مزوّد الخدمة**، لذلك لم أُضمّن تكاملاً وهمياً؛ التكامل الحالي يدوي وموثوق.

## 6) الترجمة

- نصوص الواجهة: `__('English text')` ومقابلها في `lang/ar.json`. لإضافة لغة جديدة أنشئ `lang/xx.json` وأضفها في `LocaleController`/`SetLocale`.
- محتوى الدورات: حقول `title_ar` و`description_ar` و`body_ar` في نماذج لوحة الأدمن.

## 7) التطبيق على الجوال

- **PWA:** افتح الموقع من Chrome/Safari ← «إضافة إلى الشاشة الرئيسية».
- **API للتطبيق الأصلي:** `POST /api/login`، `GET /api/courses`، `GET /api/courses/{id}`، `GET /api/progress`، `GET /api/reviews`، `GET /api/certificates/verify/{code}` ... (Bearer token من Sanctum). شغّل `php artisan route:list --path=api`.

## 8) هيكل المشروع

```
app/Http/Controllers   واجهات الموقع + Admin + Teacher + Api
app/Services           الشهادات (CertificatePdf)، الدفع (Payments)، الاختبارات، المساعد
resources/views        كل الصفحات (Blade) — layouts/ components/ admin/ ...
resources/css|js       التصميم (Tailwind 4 + Alpine) — يُبنى إلى public/build
database/seeders/data  كتالوج الدورات الجاهز
storage/fonts          خط Tajawal لشهادات PDF العربية
```
