# نظام جامعة الأمانوس

موقع الجامعة، ومحرر صفحات مرئي بالسحب والإفلات، وبوابة للطالب، ولوحة إدارة كاملة. مبني بـ **Laravel 13** و**MySQL**، بواجهة عربية RTL ولا يحتاج Node أو خطوة بناء.

## المحتويات

| القسم | ما يقدمه |
|---|---|
| الموقع العام | الرئيسية، الأفرع الدراسية (4 كليات و4 معاهد) بمقرراتها وكادرها، الأخبار، الخطط، الجداول، التقويم، عن الجامعة |
| بوابة الطالب | البيانات الشخصية، العلامات والمعدل، كشف علامات للطباعة، الرسوم، الخطة والجداول |
| لوحة الإدارة | الطلاب، العلامات، الرسوم، الكليات، المقررات، الكادر، الملفات، الأخبار، القوائم، الوسائط، المستخدمين، الإعدادات، سجل النشاط |
| المحرر المرئي | أقسام وأعمدة، 15 عنصراً، سحب وإفلات، تعديل مباشر على الصفحة، معاينة للكمبيوتر واللوحي والموبايل، تراجع وإعادة، مسودة ونشر، استعادة نسخ سابقة |

## المتطلبات

- PHP 8.3 أو أحدث مع الإضافات `pdo_mysql` و`mbstring` و`dom`
- Composer 2
- MySQL 8

## التثبيت

1. أنشئ قاعدة البيانات ومستخدماً خاصاً بها (لا تستخدم `root`):

```sql
CREATE DATABASE amanus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'amanus'@'localhost' IDENTIFIED BY 'ضع-كلمة-مرور-قوية';
GRANT ALL PRIVILEGES ON amanus.* TO 'amanus'@'localhost';
```

2. ثبّت المشروع:

```bash
git clone https://github.com/ABDULLAHTALLAT/Amanus-University.git
cd Amanus-University
composer install
cp .env.example .env      # على ويندوز: copy .env.example .env
php artisan key:generate
```

3. افتح `.env` وضع `DB_PASSWORD` و`ADMIN_EMAIL`. إذا تركت `ADMIN_PASSWORD` فارغاً تُولَّد كلمة مرور مؤقتة وتظهر **مرة واحدة** في الطرفية.

4. أنشئ الجداول والبيانات ثم شغّل:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

افتح <http://localhost:8000>، والدخول من <http://localhost:8000/login>.

للتجربة المحلية ضع `SEED_DEMO=true` قبل الأمر `migrate --seed` ليُنشأ طالب تجريبي وتظهر بيانات دخوله في الطرفية.

لإنشاء مدير جديد أو استعادة الدخول: `php artisan amanus:admin you@example.com`

## الصلاحيات

| الدور | الصلاحية |
|---|---|
| مدير | كل شيء |
| محرر | المحتوى فقط: الصفحات، الأخبار، الأفرع، المقررات، الكادر، الملفات، القوائم، الوسائط |
| طالب | بياناته وعلاماته المنشورة ورسومه فقط |

لا يوجد تسجيل ذاتي؛ الإدارة هي التي تنشئ الحسابات.

## المحرر المرئي

من لوحة الإدارة: **الصفحات والمحرر المرئي** ثم **فتح المحرر المرئي**.

- اسحب عنصراً من اللوحة إلى أي عمود، أو اضغط عليه لإضافته.
- اضغط على عنصر لتعديل إعداداته، واضغط مرتين على العنوان لتعديله مكانه.
- `Ctrl+S` حفظ مسودة، `Ctrl+Z` تراجع، `Ctrl+Y` إعادة.
- لا يظهر أي تعديل للزوار قبل الضغط على **نشر**.

الألوان والخطوط والشعار وبيانات التواصل تتغير من **إعدادات الموقع والتصميم**، وروابط القائمة من **قوائم الموقع**.

## النشر على الخادم

- اجعل مجلد `public` هو جذر الموقع، واستخدم HTTPS.
- اضبط `APP_ENV=production` و`APP_DEBUG=false` و`SESSION_SECURE_COOKIE=true` و`SEED_DEMO=false`.
- نفّذ `php artisan migrate --seed --force` ثم `php artisan optimize`.
- أضف مهمة cron: `* * * * * php /path/artisan schedule:run`
- خذ نسخة احتياطية دورية من قاعدة البيانات ومجلد `storage/app` وملف `.env`.

## الاختبارات

أنشئ قاعدة `amanus_test` (تُمسح عند كل تشغيل)، ثم `php artisan test`. وتعمل الاختبارات تلقائياً على GitHub Actions مع MySQL عند كل رفع.

## ملاحظات على البيانات

المحتوى مأخوذ من موقع [amanusuniversity.com](https://amanusuniversity.com):

- ملفات الخطط والجداول والتقويم لم تكن متاحة على الموقع، فتُرفع من لوحة الإدارة.
- البريد الإلكتروني للجامعة كان مخفياً، فيُضاف من الإعدادات.
- ملخصات الأخبار مختصرة. المنشورات المعروف شهرها فقط مؤرخة بأول الشهر.
- صور الصفحات روابط مباشرة من موقع الجامعة الأصلي ولا تُحمَّل داخل المشروع؛ إن توقف الموقع الأصلي ارفع نسخاً إلى مكتبة الوسائط وبدّل الروابط.
- الشعار نسخة شفافة محفوظة في `public/assets/img/logo.png`.
- راجع المقررات وأسماء الكادر مع الجامعة قبل الإطلاق.

## Design, fonts and languages

- Palette: black (dominant), the crest's petrol blue and sand. Colours and the two font pairs are editable in **Settings > Colours and fonts** (`app/Support/FontCatalog.php`).
- Moving announcement strip under the header: **Settings > Ticker**; the latest news are added automatically.
- Arabic (default) and English: the switch is in the header. Public content has `*_en` columns (run `php artisan migrate` then `php artisan db:seed --class=ContentSeeder` to fill the English text); builder widgets get an "(English)" twin for every text field. The dashboards stay Arabic.
