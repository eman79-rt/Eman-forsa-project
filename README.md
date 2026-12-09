# منصة فرص — Laravel 12 Job Board REST API

إعداد: Eman Da

مشروع تعليمي لواجهة توظيف REST API بإصدار Laravel 12. يحتوي على مصادقة Sanctum، قوائم وظائف مع ترقيم وفلاتر، تقديم للوظائف، إدارة حالة الطلب، تنزيل CV محمي، نماذج وسجلات تدقيق متعددة الأشكال، Enums، Service Layer، Observer، Events/Queued Listeners، Redis Cache، أوامر وجدولة واختبارات.

## المتطلبات
PHP 8.2+ مع امتدادات Laravel المعتادة، Composer، SQLite للتطوير، وRedis لتشغيل الكاش والطوابير/Horizon.

## التشغيل
```bash
cp .env.example .env
composer install
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

للتطوير يمكن ضبط `CACHE_STORE=array` و`QUEUE_CONNECTION=sync`. للإنتاج اضبط `CACHE_STORE=redis` و`QUEUE_CONNECTION=redis` ثم شغل `php artisan horizon` و`php artisan schedule:work` (أو cron كل دقيقة لتشغيل `schedule:run`). شغل `php artisan jobs:expire` يدوياً لتجربة الأمر.

## تشغيل الاختبارات والتغطية
```bash
php artisan test
XDEBUG_MODE=coverage php artisan test --coverage --min=75
```
الاختبارات معزولة بـ`RefreshDatabase`، وتستخدم اختبارات الوحدة دون قاعدة بيانات. أضف `Mail::fake()`, `Queue::fake()`, `Event::fake()`, `Storage::fake()` في أي سيناريو يختبر الآثار الجانبية. ملف phpunit يضبط البريد والصفوف والقاعدة ببيئة اختبار. فحص التغطية يتطلب Xdebug أو PCOV.

## API أمثلة
- `POST /api/v1/register` الحقول: name,email,password,password_confirmation,role (candidate|company).
- `POST /api/v1/login` ثم استخدم `Authorization: Bearer <token>`.
- `GET /api/v1/jobs?city=دمشق&work_type=remote&salary_min=1000&q=Laravel`
- `GET /api/v1/jobs/{slug}`
- `POST /api/v1/jobs/{slug}/applications` للمرشح، JSON cover_letter أو multipart مع cv.
- `GET /api/v1/me/applications`
- `GET /api/v1/applications/{id}/cv` للإدارة أو مالك الشركة صاحبة الوظيفة.
- `PATCH /api/v1/applications/{id}/status` لحالة reviewing|interview|accepted|rejected.
- `POST /api/v1/companies` إنشاء ملف شركة لصاحب الشركة.
- `POST /api/v1/companies/{id}/jobs` إنشاء وظيفة، و`PUT` لتعديلها و`DELETE` لحذفها (المسارات تتحقق من الملكية).
- `PATCH /api/v1/companies/{id}` بيانات الشركة. `POST /api/v1/admin/companies/{id}/verify` للإدارة.

تعود أخطاء التحقق بصيغة JSON مع 422، والتجاوز المحدد للمعدل يعيد 429. استخدم `php artisan route:list --path=api` لمراجعة المسارات.

## اعتبارات مهمة
فحص MIME لا يكفي وحده لاكتشاف البرمجيات الخبيثة؛ يلزم ربط ClamAV أو خدمة فحص فعلية قبل الإنتاج. خيار `NullFileScanner` للتطوير فقط. الرفع يستعمل قرص local الخاص ولا تنشئ له رابطاً عاماً. استخدم أقراص Redis للـcache والطوابير عند تشغيل Horizon.
