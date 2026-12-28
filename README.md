# Your Car — Laravel (API + لوحة التحكم) 🚗

باك إند كامل لتطبيق توصيل (زي أوبر / inDrive) مبني بـ **Laravel 13** وبيقدّم:

- **REST API** لتطبيق العميل وتطبيق السواق (Flutter).
- **لوحة تحكم** للإدارة (Blade، عربي RTL، غامق + برتقالي) — من غير أي build خطوة npm.
- نفس منطق النسخة الويب الشغالة على <https://yourcar-swo0.onrender.com> (الأسعار، العمولة ٧٪، مكافأة المشوار الخامس ببلاش، التحصيل بإنستاباي/فودافون كاش).

التطبيقين (Flutter) في ريبوهات منفصلة:

- العميل: <https://github.com/islamnasf/yourcar-rider-flutter>
- السواق: <https://github.com/islamnasf/yourcar-driver-flutter>

---

## المكوّنات

| المسار | الوصف |
|---|---|
| `app/Http/Controllers/Api` | كل نقاط الـREST API |
| `app/Http/Controllers/Admin` | صفحات لوحة التحكم |
| `app/Services/Pricing.php` | حساب السعر (مسافة + وقت + أقل أجرة + رسوم حجز) |
| `app/Services/RideFlow.php` | دورة حياة الرحلة + العمولة + مكافأة المشوار الخامس |
| `app/Models/Setting.php` | إعدادات الأسعار والعمولة والتحصيل (في الداتابيز، تتعدل من اللوحة) |
| `resources/views` | واجهات لوحة التحكم (Blade) |
| `database/migrations` | users / rides / settlements / settings / api_tokens |

## التشغيل محليًا

المتطلبات: **PHP 8.3+** (بـ pdo_sqlite و mbstring و openssl) و**Composer**.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite      # قاعدة SQLite جاهزة، مش محتاج MySQL
php artisan migrate --seed
php artisan serve                   # http://127.0.0.1:8000
```

- لوحة التحكم: <http://127.0.0.1:8000/admin>
- حساب الإدارة الأول: `ADMIN_PHONE` / `ADMIN_PASS` من `.env` (الافتراضي `01225933893` / `Yourcar@2026`) — **غيّره بعد أول دخول**.
- لوحة التحكم فيها: نظرة عامة، السواقين (موافقة/إيقاف)، العملاء، الرحلات، التحويلات (تأكيد/رفض)، التقارير، الإعدادات.

### تغيير الأسعار والعمولة
كلها من صفحة **الإعدادات** في اللوحة (فتحة العداد، سعر الكيلو، سعر الدقيقة، أقل أجرة، رسوم الحجز، نسبة العمولة، كل كام مشوار المشوار اللي بعده ببلاش، أرقام إنستاباي وفودافون كاش).

## الـAPI

كل الردود JSON. المسارات المحمية بتحتاج هيدر `Authorization: Bearer <token>`.

| Method | المسار | الوصف |
|---|---|---|
| GET | `/api/ping` | فحص إن السيرفر شغال |
| GET | `/api/settings/public` | الأسعار والإعدادات اللي التطبيق محتاجها |
| POST | `/api/register` | تسجيل عميل أو سواق (`role`, `name`, `phone`, `password`, وللسواق `carModel`, `plate`, `carColor`) |
| POST | `/api/login` | دخول → `{token, user}` |
| GET | `/api/me` | بيانات الحساب |
| POST | `/api/password` | تغيير كلمة المرور |
| POST | `/api/estimate` | سعر متوقع قبل الطلب (`from`, `to`) |
| POST | `/api/rides` | طلب رحلة |
| GET | `/api/rides/mine` | رحلات العميل |
| GET | `/api/rides/{code}` | تفاصيل رحلة |
| POST | `/api/rides/{code}/cancel` | إلغاء رحلة |
| POST | `/api/rides/{code}/accept` | السواق يقبل رحلة |
| POST | `/api/rides/{code}/status` | السواق يغيّر الحالة: `arrived` → `started` → `completed` |
| GET | `/api/driver/rides` | للسواق: الرحلة الشغالة + الطلبات المتاحة + السجل + الإحصائيات |
| POST | `/api/driver/online` | متاح / غير متاح |
| POST | `/api/driver/location` | إرسال موقع السواق |
| POST | `/api/driver/settlement` | السواق يبعت طلب تأكيد تحويل عمولة |

مثال:

```bash
curl -X POST https://YOUR-APP.onrender.com/api/login \
  -H 'Content-Type: application/json' \
  -d '{"phone":"01001234567","password":"123456"}'
```

## النشر على Render

الريبو فيه `Dockerfile` + `render.yaml` جاهزين.

1. Render → **New → Blueprint** → اختار الريبو `yourcar-laravel` (Render هيقرا `render.yaml`).
2. أو **New → Web Service → Docker** وحدد `Dockerfile`.
3. متغيرات البيئة المهمة (اللي في `render.yaml`): `APP_ENV=production`، `APP_DEBUG=false`، `ADMIN_PHONE`، `ADMIN_PASS`، `DB_CONNECTION=sqlite`.
4. بعد النشر: `https://<service>.onrender.com/admin` وادخل بحساب الإدارة.

> **مهم:** على الخطة المجانية الديسك مش دائم، فقاعدة SQLite بترجع لحالتها الأولية مع كل deploy/restart (الحسابات والرحلات تختفي). للاستخدام الحقيقي اربط Postgres: ضيف `DB_CONNECTION=pgsql` و`DATABASE_URL` من Render، وشيل سطر `DB_CONNECTION=sqlite` من `render.yaml`.

## ملاحظات

- التوكنز بتتخزن في جدول `api_tokens` (مش جلسات)، والتوكن بيفضل صالح لحد ما المستخدم يعمل logout من التطبيق (المسح من التطبيق) أو تمسحه من الداتابيز.
- الداشبورد بيستخدم جلسة عادية (session) مع حماية CSRF على كل الفورمات.
- الاختبارات: `php artisan test` (فيها اختبار smoke للـAPI).
