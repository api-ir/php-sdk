<div dir="rtl">

# کیت توسعه‌ی رسمی PHP برای api.ir

با این SDK وب‌سرویس‌های api.ir را در پروژه‌ی PHP خود فراخوانی کنید؛ ساده، بدون وابستگی بیرونی و آماده‌ی استفاده در هر پروژه‌ی سمت سرور.

نسخه‌ی `1.0.0`

**فهرست مطالب**

1. [معرفی api.ir](#۱-معرفی-apiir)
2. [ثبت‌نام و دریافت کلید](#۲-ثبتنام-و-دریافت-کلید)
3. [شروع سریع](#۳-شروع-سریع)
4. [قرارداد خروجی](#۴-قرارداد-خروجی)
5. [فهرست کامل وب‌سرویس‌ها](#۵-فهرست-کامل-وبسرویسها)
6. [راهنمای هر سرویس](#۶-راهنمای-هر-سرویس)
7. [سناریوهای پرکاربرد](#۷-سناریوهای-پرکاربرد)
8. [بررسی اتصال و کلید](#۸-بررسی-اتصال-و-کلید)
9. [مدیریت خطا](#۹-مدیریت-خطا)
10. [نکات امنیتی و عملیاتی](#۱۰-نکات-امنیتی-و-عملیاتی)
11. [پشتیبانی و منابع](#۱۱-پشتیبانی-و-منابع)

---

## ۱. معرفی api.ir

پلتفرم ابری **api.ir** وب‌سرویس‌های **احراز هویت، استعلام هویتی و بانکی، کد تایید (OTP) و پیامک** را یکجا و با **یک کلید یکپارچه** در اختیار کسب‌وکار شما می‌گذارد. همه‌ی سرویس‌ها **ساختار RESTful یکسان** دارند؛ یک بار متصل می‌شوید و هر قابلیت تازه را با چند خط کد به نرم‌افزارتان اضافه می‌کنید. با **پایداری بالای ۹۹.۹٪**، زیرساختی مطمئن برای رشد کسب‌وکارتان دارید. همین امروز بدون هزینه‌ی اولیه شروع کنید و فقط به اندازه‌ی مصرف بپردازید.

### ویژگی‌های کلیدی

- **پرداخت به‌ازای مصرف (PayAsYouGo)** که به‌ازای هر فراخوانی کسر می‌شود، و **نداشتن هزینه‌ی اولیه**
- **فعال‌سازی آنی و لحظه‌ای** پس از ساخت کلید در `https://p.api.ir`
- **سرویس‌های مدیریت‌شده با مدیریت لاگ** همه‌ی فراخوانی‌ها در پنل کاربری
- سرویس **Sandbox Echo** روی `https://s.api.ir/api/sandbox/echo` برای تست و پیاده‌سازی آسان
- **نمونه‌کدهای آماده برای تمامی زبان‌های برنامه‌نویسی و اکثر کتابخانه‌ها** از طریق `https://s.api.ir/code`
- ارائه‌ی **پروتکل OpenAPI به‌روز** به آدرس `https://s.api.ir/json` (همان ورودی ساخت این SDK)
- **مستندات تخصصی و حرفه‌ای** و **مستندات Postman** به آدرس `https://documenter.getpostman.com/view/40733477/2sAYJ7gJsi`
- ساخت **۵ کلید برای هر حساب کاربری به‌صورت رایگان** و اتصال **۵ نرم‌افزار یا پلتفرم**
- امکان **مدیریت IP و محدودیت برای هر کلید**
- استاندارد **Bearer Token** و ویژگی‌های بسیار دیگر که پیاده‌سازی و توسعه‌ی برنامه‌هایتان را جلو می‌اندازد
- **استاندارد پایداری بالای ۹۹.۹٪** با شفافیت — اطمینان از استفاده از یک **پلتفرم رده‌اول ایران**؛ در هر لحظه می‌توانید اپتایم سرویس‌ها را در `https://status.api.ir/status/api-ir` مشاهده نمایید

---

## ۲. ثبت‌نام و دریافت کلید

1. **ثبت‌نام:** در پنل کاربری `https://p.api.ir` حساب رایگان بسازید؛ هزینه‌ی اولیه ندارد.
2. **ساخت کلید:** در همان پنل یک کلید API بسازید. هر حساب **۵ کلید رایگان** دارد، کلید **آنی** فعال می‌شود و برای هر کلید می‌توانید **محدودیت IP** تعیین کنید.
3. **قرار دادن کلید در SDK:** کلید را کپی کنید و در ثابت `APIIR_TOKEN` فایل `config.php` قرار دهید، سپس به بخش ۳ بروید. اعتبار حساب و لاگ همه‌ی فراخوانی‌ها در همان پنل دیده می‌شود.

> برای هر نرم‌افزار یک کلید مجزا بسازید و پس از تحویل پروژه کلید را حذف کنید.

---

## ۳. شروع سریع

**پیش‌نیاز:** PHP نسخه‌ی 8.3 به بالا و افزونه‌ی `curl`

1. پوشه‌ی `apiir` را از مخزن یا فایل Release دریافت کنید و کنار اسکریپت خود بگذارید.
2. فایل `config.php` را باز کنید و کلید را قرار دهید. سه تنظیم SDK کنار هم در همین فایل است:

</div>

```php
define('APIIR_TOKEN', 'YOUR_API_TOKEN');
define('APIIR_TIMEOUT', 90);
define('APIIR_SSL_VERIFY', true);
```

<div dir="rtl">

3. نمونه‌ی زیر را اجرا کنید.

### نمونه کد شروع سریع

این نمونه بررسی می‌کند که کد ملی و شماره موبایل متعلق به یک نفر باشند:

</div>

```php
require_once __DIR__ . '/apiir/services/shahkar.php';

$result = apiir_shahkar('0010007700', '09120000000', false);

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'] ? 'تطابق دارد' : 'تطابق ندارد';
```

<div dir="rtl">

### احراز هویت

کلید را در پنل `https://p.api.ir` بسازید و در ثابت `APIIR_TOKEN` فایل `config.php` قرار دهید. SDK آن را در هدر `Authorization` همه‌ی درخواست‌ها می‌فرستد و هیچ سرویسی پارامتر کلید ندارد. کلید تنظیم‌نشده یا نامعتبر، خروجی ناموفق با کد `401` می‌دهد. کلید را فقط سمت سرور نگه دارید.

### تنظیم Timeout

مقدار سراسری **۹۰ ثانیه** است و با ثابت `APIIR_TIMEOUT` در فایل `config.php` تغییر می‌کند. برای تغییر آن در یک فراخوانی، آرگومان آخر سرویس را بر حسب ثانیه بدهید:

</div>

```php
$result = apiir_shahkar('0010007700', '09120000000', false, 20);
```

<div dir="rtl">

با پایان این زمان، خروجی ناموفق است و دلیل آن در `message` می‌آید؛ هیچ استثنایی پرتاب نمی‌شود.

### اعتبارسنجی SSL

مقدار `APIIR_SSL_VERIFY` در `config.php` پیش‌فرض فعال است و برای همه‌ی سرویس‌ها یکسان اعمال می‌شود. راه‌حل درست خطای گواهی، به‌روزرسانی گواهی‌های ریشه‌ی سرور است.

> **هشدار:** خاموش کردن اعتبارسنجی SSL کلید و داده‌های شما را در معرض شنود قرار می‌دهد. فقط به‌صورت موقت و برای عیب‌یابی از آن استفاده کنید.

---

## ۴. قرارداد خروجی

همه‌ی سرویس‌ها در هر شرایطی یک آرایه با این چهار عضو برمی‌گردانند:

| عضو | نوع | معنا |
|---|---|---|
| `success` | `bool` | فقط وقتی `true` است که سرویس موفق اعلام کرده باشد |
| `code` | `int` | کد سرویس؛ پیش از دریافت پاسخ `0` |
| `message` | `string` یا `null` | پیام سرویس یا دلیل خطا؛ اگر سرویس پیامی نفرستد خالی است |
| `data` | هر نوع یا `null` | نتیجه‌ی سرویس؛ در حالت خطا معمولاً خالی |

> **همیشه اول `success` را بررسی کنید، سپس در صورت `null` نبودن `data`، مقدار آن را بخوانید.**

الگوی استاندارد استفاده:

</div>

```php
$result = apiir_shahkar('0010007700', '09120000000', false);

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

$data = $result['data'];
```

<div dir="rtl">

موفق بودن یعنی درخواست پردازش شده است، نه مثبت بودن نتیجه. در سرویس‌های تطبیق، `success` برابر `true` و `data` برابر `false` یعنی «تطابق ندارد».

---

## ۵. فهرست کامل وب‌سرویس‌ها

همه‌ی ۷۲ سرویس به ترتیب مستندات رسمی:

| سرویس | نام فارسی | شرح مختصر | پیاده‌سازی |
|---|---|---|---|
| `Echo` | Echo | تست و پیاده‌سازی رایگان با ساختاری یکسان با سایر وب‌سرویس‌ها | [echo.php](services/echo.php) |
| `Shahkar` | احراز هویت شاهکار | تطبیق کد ملی با شماره موبایل؛ استعلام رمزشده، پشتیبانی از اشخاص حقوقی | [shahkar.php](services/shahkar.php) |
| `ShahkarLite` | احراز هویت شاهکار Lite | نسخه Lite شاهکار؛ تطبیق کد ملی با موبایل، مناسب کسب‌وکارهای کوچک | [shahkar-lite.php](services/shahkar-lite.php) |
| `ShahkarPro` | احراز هویت شاهکار Pro | نسخه Pro شاهکار با پایداری بالاتر، مناسب سازمان‌ها و کسب‌وکارهای بزرگ | [shahkar-pro.php](services/shahkar-pro.php) |
| `PersonInfo` | استعلام مشخصات هویتی | استعلام مشخصات هویتی و زنده بودن فرد با کد ملی و تاریخ تولد | [person-info.php](services/person-info.php) |
| `PersonData` | استعلام مشخصات هویتی 2 | استعلام مشخصات هویتی و زنده بودن به‌همراه عکس کارت ملی | [person-data.php](services/person-data.php) |
| `CardMatch` | تطبیق کد ملی با کارت بانکی | اطمینان از تعلق کارت بانکی به کد ملی مشتری | [card-match.php](services/card-match.php) |
| `CardMobileMatch` | تطبیق کارت بانکی با موبایل | اطمینان از تعلق کارت بانکی به شماره موبایل مشتری | [card-mobile-match.php](services/card-mobile-match.php) |
| `IbanMatch` | تطبیق کد ملی با شبا | اطمینان از تعلق شماره شبا به کد ملی مشتری | [iban-match.php](services/iban-match.php) |
| `IbanMatchPro` | تطبیق کد ملی با شبا پرو (سیاح) | تطبیق شبا با کد ملی بدون تاریخ تولد (سیاح) | [iban-match-pro.php](services/iban-match-pro.php) |
| `Call` | وب سرویس تماس تلفنی | برقراری تماس تلفنی و پخش پیام صوتی برای فهرستی از شماره‌ها | [call.php](services/call.php) |
| `CallOTP` | وب سرویس OTP تلفنی | اعلام کد یک‌بارمصرف از طریق تماس تلفنی، پشتیبان پیامک | [call-otp.php](services/call-otp.php) |
| `CallOTPalt` | وب سرویس OTP تلفنی alt | اعلام کد یک‌بارمصرف با تماس تلفنی روی شبکه‌ی مجزا، پشتیبان CallOTP | [call-otp-alt.php](services/call-otp-alt.php) |
| `SmsOTP` | وب سرویس OTP پیامکی | ارسال کد یا رمز یک‌بارمصرف پیامکی به تمامی شماره‌ها | [sms-otp.php](services/sms-otp.php) |
| `SendSms` | ارسال پیامک خدماتی | ارسال انواع پیامک با خط اختصاصی و خدماتی به فهرستی از شماره‌ها | [send-sms.php](services/send-sms.php) |
| `VideoVerify` | احراز ویدئویی بایومتریک | احراز هویت بایومتریک ویدئویی با تطبیق چهره، زنده‌سنجی و گفتار | [video-verify.php](services/video-verify.php) |
| `Enamad` | استعلام دارنده اینماد | استعلام وضعیت نماد اعتماد الکترونیکی یک وب‌سایت | [enamad.php](services/enamad.php) |
| `EducationalExemption` | استعلام معافیت تحصیلی | استعلام وضعیت معافیت تحصیلی و تاریخ شروع و پایان آن | [educational-exemption.php](services/educational-exemption.php) |
| `IsHoliday` | استعلام تعطیلی امروز | تعیین تعطیل بودن امروز برای اجرا یا توقف سرویس‌ها | [is-holiday.php](services/is-holiday.php) |
| `VehicleInfoOtp` | سرویس رمز OTP دریافت مشخصات و مدل خودرو | ارسال کد یک‌بارمصرف به مالک خودرو، پیش‌نیاز `VehicleInfo` | [vehicle-info-otp.php](services/vehicle-info-otp.php) |
| `VehicleInfo` | احراز مالکیت و مشخصات و مدل خودرو | استعلام مدل، سیستم، کاربری و رنگ خودرو با کد یک‌بارمصرف مالک | [vehicle-info.php](services/vehicle-info.php) |
| `Wallpaper` | وب سرویس بگراند پویا برنامه | دریافت روزانه‌ی تصویر پس‌زمینه‌ی جدید برای نرم‌افزار یا سایت | [wallpaper.php](services/wallpaper.php) |
| `IPLocation` | وب سرویس تشخیص موقعیت IP | دریافت موقعیت جغرافیایی یک IP | [ip-location.php](services/ip-location.php) |
| `CheckEmail` | اعتبار سنجی ایمیل | استعلام صحت آدرس و فعال بودن یک ایمیل | [check-email.php](services/check-email.php) |
| `IPIsIran` | وب سرویس تشخیص IP ایرانی | تشخیص ایرانی بودن IP کاربر | [ip-is-iran.php](services/ip-is-iran.php) |
| `MyIP` | وب سرویس دریافت IP برنامه (کلاینت) | دریافت IP برنامه برای بررسی اتصال و تنظیم محدودیت IP کلیدها | [my-ip.php](services/my-ip.php) |
| `BankAccountInfo` | استعلام شبا با شماره حساب | استعلام شماره شبای متعلق به یک شماره حساب بانکی | [bank-account-info.php](services/bank-account-info.php) |
| `BankCardInfo` | استعلام مشخصات کارت بانکی | استعلام نام دارنده، شماره شبا و شماره حساب از شماره کارت | [bank-card-info.php](services/bank-card-info.php) |
| `CardInfo` | استعلام نام مالک کارت بانکی | استعلام نام صاحب یک کارت بانکی | [card-info.php](services/card-info.php) |
| `CardToIban` | سرویس تبدیل کارت به شبا | دریافت مشخصات شبای یک کارت بانکی | [card-to-iban.php](services/card-to-iban.php) |
| `IbanInfo` | استعلام نام دارنده شبا | استعلام نام شخص، نام بانک و فعال بودن شبا | [iban-info.php](services/iban-info.php) |
| `CompanyInfo` | استعلام شخص حقوقی | استعلام اطلاعات ثبتی شخص حقوقی با شناسه ملی | [company-info.php](services/company-info.php) |
| `CompanyMembers` | استعلام اعضای هیئت مدیره | فهرست اعضای هیئت مدیره و سهامداران شرکت با سمت‌ها | [company-members.php](services/company-members.php) |
| `CompanyNewspapers` | استعلام اگهی های روزنامه رسمی | استعلام آگهی‌های منتشرشده‌ی شرکت در روزنامه‌های رسمی | [company-newspapers.php](services/company-newspapers.php) |
| `CompanySignatories` | استعلام صاحبین حق امضا شرکت‌ها | فهرست صاحبان حق امضای شرکت طبق روزنامه رسمی | [company-signatories.php](services/company-signatories.php) |
| `TaxRecords` | استعلام پرونده ها مالیاتی | استعلام پرونده‌های مالیاتی و وضعیت ثبت‌نام اشخاص حقیقی و حقوقی | [tax-records.php](services/tax-records.php) |
| `GeoToAddress` | تبدیل لوکیشن به آدرس | تبدیل مختصات جغرافیایی به استان، شهر و آدرس | [geo-to-address.php](services/geo-to-address.php) |
| `PostalCodeInfo` | سرویس استعلام کدپستی | استعلام آدرس دقیق یک کد پستی از پست | [postal-code-info.php](services/postal-code-info.php) |
| `PostalCodePro` | سرویس استعلام کدپستی نسخه Pro | استعلام آدرس دقیق کد پستی به‌همراه موقعیت جغرافیایی | [postal-code-pro.php](services/postal-code-pro.php) |
| `PostalTracking` | سرویس رهیگیری بسته پستی | پیگیری وضعیت و رویدادهای مرسوله‌ی پستی با کد رهگیری | [postal-tracking.php](services/postal-tracking.php) |
| `PostalCodeLocation` | سرویس دریافت لوکیشن با کدپستی | دریافت موقعیت جغرافیایی یک کد پستی | [postal-code-location.php](services/postal-code-location.php) |
| `ChatGPT` | وب سرویس Chat GPT | دسترسی به GPT نسخه ۴ برای پردازش متن | [chat-gpt.php](services/chat-gpt.php) |
| `TextToSpeech` | تبدیل متن به صوت با هوش مصنوعی بومی | تبدیل متن کوتاه به صوت با هوش مصنوعی بومی | [text-to-speech.php](services/text-to-speech.php) |
| `Sana` | استعلام سامانه ثنا | استعلام داشتن یا نداشتن شماره ثنا برای شخص حقیقی یا حقوقی | [sana.php](services/sana.php) |
| `UnpaidCheque` | استعلام تعداد چک برگشتی | استعلام تعداد و مبلغ چک‌های برگشتی (سطح ۲) | [unpaid-cheque.php](services/unpaid-cheque.php) |
| `UnpaidChequeLite` | استعلام تعداد چک برگشتی Lite | استعلام فقط تعداد چک‌های برگشتی فرد | [unpaid-cheque-lite.php](services/unpaid-cheque-lite.php) |
| `UnpaidChequePro` | استعلام تعداد چک برگشتی پرو | استعلام تعداد، مبلغ و فهرست چک‌های برگشتی با شعبه | [unpaid-cheque-pro.php](services/unpaid-cheque-pro.php) |
| `ChequeColor` | استعلام رنگ چک صیادی | استعلام رنگ چک صیادی برای سنجش ریسک معامله | [cheque-color.php](services/cheque-color.php) |
| `ChequeInfo` | استعلام مشخصات چک صیادی | استعلام مشخصات کامل چک صیادی با شناسه چک | [cheque-info.php](services/cheque-info.php) |
| `License` | استعلام اعتبار مجوز شغلی | استعلام اعتبار مجوز شغلی (پروانه کسب) با کد پیگیری | [license.php](services/license.php) |
| `MedicalLicense` | استعلام اعتبار پروانه پزشکی | استعلام اعتبار پروانه پزشکی | [medical-license.php](services/medical-license.php) |
| `ActiveLoans` | استعلام تسهیلات فعال بانکی | استعلام تسهیلات و وام‌های فعال، مانده بدهی و معوقات | [active-loans.php](services/active-loans.php) |
| `PassportStatus` | استعلام وضعیت پاسپورت | استعلام اعتبار و وضعیت گذرنامه‌ی فرد | [passport-status.php](services/passport-status.php) |
| `DrivingScore` | استعلام نمره منفی گواهینامه | استعلام نمره منفی گواهینامه و اجازه‌ی رانندگی | [driving-score.php](services/driving-score.php) |
| `DrivingLicense` | استعلام گواهینامه رانندگی جدید | استعلام اعتبار گواهینامه رانندگی (نسخه جدید) | [driving-license.php](services/driving-license.php) |
| `MilitaryStatus` | استعلام خدمت سربازی | استعلام وضعیت نظام وظیفه با کد ملی و تاریخ تولد | [military-status.php](services/military-status.php) |
| `ActivePlatesPro` | استعلام پلاک های فعال پرو | فهرست پلاک‌های فعال فرد فقط با کد ملی، همراه با محل شماره‌گذاری | [active-plates-pro.php](services/active-plates-pro.php) |
| `ActivePlates` | استعلام پلاک های فعال | فهرست پلاک‌های فعال فرد با وضعیت فک و تاریخ | [active-plates.php](services/active-plates.php) |
| `PlateHistory` | استعلام تاریخچه پلاک | تاریخچه‌ی پلاک، مدل خودرو و تاریخ نصب و فک | [plate-history.php](services/plate-history.php) |
| `VehicleDocument` | استعلام کارت و سند خودرو | استعلام وضعیت کارت خودرو و سند مالکیت | [vehicle-document.php](services/vehicle-document.php) |
| `TechnicalInspection` | وب سرویس معاینه فنی خودرو | استعلام معاینه فنی خودرو یا موتورسیکلت و تاریخ انقضای آن | [technical-inspection.php](services/technical-inspection.php) |
| `VehicleViolationSummary` | وب سرویس استعلام جمعی خلافی خودرو | استعلام جمع خلافی‌های خودرو با شناسه قبض و پرداخت | [vehicle-violation-summary.php](services/vehicle-violation-summary.php) |
| `VehicleViolation` | وب سرویس استعلام خلافی خودرو | استعلام خلافی‌های خودرو با جزئیات هر تخلف | [vehicle-violation.php](services/vehicle-violation.php) |
| `NationalityStatus` | استعلام وضعیت اتباع | استعلام اعتبار کارت اتباع از مراجع انتظامی | [nationality-status.php](services/nationality-status.php) |
| `WatterBill` | وب سرویس قبض آب | بررسی وضعیت پرداخت و بدهی قبض آب | [watter-bill.php](services/watter-bill.php) |
| `WatterBillInfo` | وب سرویس قبض آب با جزئیات | وضعیت پرداخت قبض آب به‌همراه مشخصات مشترک | [watter-bill-info.php](services/watter-bill-info.php) |
| `GasBill` | وب سرویس قبض گاز | بررسی وضعیت پرداخت و بدهی قبض گاز | [gas-bill.php](services/gas-bill.php) |
| `GasBillInfo` | وب سرویس قبض گاز با جزئیات | وضعیت پرداخت قبض گاز به‌همراه مشخصات اشتراک | [gas-bill-info.php](services/gas-bill-info.php) |
| `PowerBill` | وب سرویس قبض برق | بررسی وضعیت پرداخت و بدهی قبض برق | [power-bill.php](services/power-bill.php) |
| `PowerBillInfo` | وب سرویس قبض برق با جزئیات | وضعیت پرداخت قبض برق به‌همراه مشخصات مشترک | [power-bill-info.php](services/power-bill-info.php) |
| `MobileBill` | وب سرویس قبض موبایل | بررسی وضعیت پرداخت و بدهی قبض موبایل | [mobile-bill.php](services/mobile-bill.php) |
| `TelBill` | وب سرویس قبض تلفن ثابت | بررسی وضعیت پرداخت و بدهی قبض تلفن ثابت | [tel-bill.php](services/tel-bill.php) |

---

## ۶. راهنمای هر سرویس

همه‌ی سرویس‌ها به‌جز `Echo` از اعتبار حساب مصرف می‌کنند. فایل هر سرویس مستقل است و فقط فایل همان سرویس را وارد کنید.

### Echo — Echo

تست و پیاده‌سازی رایگان با ساختاری یکسان با سایر وب‌سرویس‌ها.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `name` | رشته | بله | نام شما | `علی` |

</div>

```php
require_once __DIR__ . '/apiir/services/echo.php';

$result = apiir_echo('علی');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['greeting'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "greeting": "سلام علی",
  "job": "Developer",
  "quirks": [
    "..."
  ],
  "tokenStatus": false
}
```

<div dir="rtl">

**نکته:** این سرویس رایگان است و برای بررسی اتصال و کلید پیش از پیاده‌سازی مناسب است (بخش ۸).

### احراز هویت شاهکار — Shahkar

تطبیق کد ملی با شماره موبایل؛ استعلام رمزشده، پشتیبانی از اشخاص حقوقی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی یا شناسه ملی | `0010007700` |
| `mobile` | رشته | بله | شماره موبایل با قالب 09120001111 | `09120000000` |
| `isCompany` | بولی | بله | شخص حقوقی `true` و شخص حقیقی `false` | `false` |

</div>

```php
require_once __DIR__ . '/apiir/services/shahkar.php';

$result = apiir_shahkar('0010007700', '09120000000', false);

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'] ? 'تطابق دارد' : 'تطابق ندارد';
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
true
```

<div dir="rtl">

**نکته:** برای شخص حقوقی، شناسه ملی را در `nationalCode` و `true` را در `isCompany` بدهید.

### احراز هویت شاهکار Lite — ShahkarLite

نسخه Lite شاهکار؛ تطبیق کد ملی با موبایل، مناسب کسب‌وکارهای کوچک.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |
| `mobile` | رشته | بله | شماره موبایل با قالب 09120001111 | `09120000000` |

</div>

```php
require_once __DIR__ . '/apiir/services/shahkar-lite.php';

$result = apiir_shahkar_lite('0010007700', '09120000000');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'] ? 'تطابق دارد' : 'تطابق ندارد';
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
true
```

<div dir="rtl">

### احراز هویت شاهکار Pro — ShahkarPro

نسخه Pro شاهکار با پایداری بالاتر، مناسب سازمان‌ها و کسب‌وکارهای بزرگ.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی یا شناسه ملی | `0010007700` |
| `mobile` | رشته | بله | شماره موبایل با قالب 09120001111 | `09120000000` |
| `isCompany` | بولی | بله | شخص حقوقی `true` و شخص حقیقی `false` | `false` |

</div>

```php
require_once __DIR__ . '/apiir/services/shahkar-pro.php';

$result = apiir_shahkar_pro('0010007700', '09120000000', false);

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'] ? 'تطابق دارد' : 'تطابق ندارد';
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
true
```

<div dir="rtl">

**نکته:** برای شخص حقوقی، شناسه ملی را در `nationalCode` و `true` را در `isCompany` بدهید.

### استعلام مشخصات هویتی — PersonInfo

استعلام مشخصات هویتی و زنده بودن فرد با کد ملی و تاریخ تولد.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |
| `birthDate` | رشته | بله | تاریخ تولد شمسی با قالب 1370/1/1 | `1371/1/1` |

</div>

```php
require_once __DIR__ . '/apiir/services/person-info.php';

$result = apiir_person_info('0010007700', '1371/1/1');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['firstName'], ' | ', $result['data']['lastName'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "nationalCode": "0010007700",
  "firstName": "محسن",
  "lastName": "اکبری",
  "fatherName": "علی",
  "gender": 1,
  "alive": true
}
```

<div dir="rtl">

**نکته:** استفاده از این سرویس به سطح مجوز trust level نیاز دارد.

### استعلام مشخصات هویتی 2 — PersonData

استعلام مشخصات هویتی و زنده بودن به‌همراه عکس کارت ملی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |
| `birthDate` | رشته | بله | تاریخ تولد شمسی با قالب 1370/1/1 | `1371/1/1` |

</div>

```php
require_once __DIR__ . '/apiir/services/person-data.php';

$result = apiir_person_data('0010007700', '1371/1/1');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['firstName'], ' | ', $result['data']['lastName'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "nationalCode": "0010007700",
  "firstName": "علی",
  "lastName": "رضایی",
  "fatherName": "محمد",
  "gender": 1,
  "alive": true,
  "imageBase64": "iVBORw0KGgoAAAANSUhEUgAA..."
}
```

<div dir="rtl">

**نکته:** این سرویس با مجوز به سازمان‌ها و شرکت‌ها ارائه می‌شود. فیلد `imageBase64` فقط در صورت وجود تصویر مقدار دارد.

### تطبیق کد ملی با کارت بانکی — CardMatch

اطمینان از تعلق کارت بانکی به کد ملی مشتری.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |
| `birthDate` | رشته | بله | تاریخ تولد شمسی با قالب 1370/1/1 | `1371/1/1` |
| `cardNumber` | رشته | بله | شماره کارت بانکی ۱۶ رقمی | `6037990000000000` |

</div>

```php
require_once __DIR__ . '/apiir/services/card-match.php';

$result = apiir_card_match('0010007700', '1371/1/1', '6037990000000000');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'] ? 'تطابق دارد' : 'تطابق ندارد';
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
true
```

<div dir="rtl">

**نکته:** شماره کارت را بدون فاصله بفرستید.

### تطبیق کارت بانکی با موبایل — CardMobileMatch

اطمینان از تعلق کارت بانکی به شماره موبایل مشتری.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `mobile` | رشته | بله | شماره موبایل با قالب 09120001111 | `09120000000` |
| `cardNumber` | رشته | بله | شماره کارت بانکی ۱۶ رقمی | `6037990000000000` |

</div>

```php
require_once __DIR__ . '/apiir/services/card-mobile-match.php';

$result = apiir_card_mobile_match('09120000000', '6037990000000000');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'] ? 'تطابق دارد' : 'تطابق ندارد';
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
true
```

<div dir="rtl">

**نکته:** شماره کارت را بدون فاصله بفرستید.

### تطبیق کد ملی با شبا — IbanMatch

اطمینان از تعلق شماره شبا به کد ملی مشتری.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |
| `birthDate` | رشته | بله | تاریخ تولد شمسی با قالب 1370/1/1 | `1371/1/1` |
| `iban` | رشته | بله | شماره شبا ۲۶ نویسه‌ای با پیشوند IR | `IR820540102680020817909002` |

</div>

```php
require_once __DIR__ . '/apiir/services/iban-match.php';

$result = apiir_iban_match('0010007700', '1371/1/1', 'IR820540102680020817909002');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'] ? 'تطابق دارد' : 'تطابق ندارد';
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
true
```

<div dir="rtl">

### تطبیق کد ملی با شبا پرو (سیاح) — IbanMatchPro

تطبیق شبا با کد ملی بدون تاریخ تولد (سیاح).

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |
| `iban` | رشته | بله | شماره شبا ۲۶ نویسه‌ای با پیشوند IR | `IR820540102680020817909002` |

</div>

```php
require_once __DIR__ . '/apiir/services/iban-match-pro.php';

$result = apiir_iban_match_pro('0010007700', 'IR820540102680020817909002');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'] ? 'تطابق دارد' : 'تطابق ندارد';
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
true
```

<div dir="rtl">

### وب سرویس تماس تلفنی — Call

برقراری تماس تلفنی و پخش پیام صوتی برای فهرستی از شماره‌ها.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `voiceID` | رشته | بله | شناسه فایل صوتی | `397FB7F7-38A5-4748-A72B-352FF36B0D71` |
| `numbers` | آرایه | بله | فهرست شماره‌های موبایل یا تلفن ثابت | <code dir="ltr">["09120000000", "02112345678"]</code> |

</div>

```php
require_once __DIR__ . '/apiir/services/call.php';

$result = apiir_call('397FB7F7-38A5-4748-A72B-352FF36B0D71', ['09120000000', '02112345678']);

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'] ? 'تماس ثبت شد' : 'تماس ثبت نشد';
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
true
```

<div dir="rtl">

**نکته:** این سرویس تماس واقعی برقرار می‌کند.

### وب سرویس OTP تلفنی — CallOTP

اعلام کد یک‌بارمصرف از طریق تماس تلفنی، پشتیبان پیامک.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `code` | رشته | بله | کد یک‌بارمصرف | `12345` |
| `number` | رشته | بله | شماره موبایل یا تلفن ثابت | `09121112222` |

</div>

```php
require_once __DIR__ . '/apiir/services/call-otp.php';

$result = apiir_call_otp('12345', '09121112222');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'] ? 'تماس ثبت شد' : 'تماس ثبت نشد';
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
true
```

<div dir="rtl">

**نکته:** این سرویس تماس واقعی برقرار می‌کند. قالب شماره: موبایل `09121112222` یا تلفن ثابت `02122228888`.

### وب سرویس OTP تلفنی alt — CallOTPalt

اعلام کد یک‌بارمصرف با تماس تلفنی روی شبکه‌ی مجزا، پشتیبان CallOTP.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `code` | رشته | بله | کد یک‌بارمصرف | `1234` |
| `number` | رشته | بله | شماره موبایل یا تلفن ثابت | `09121112222` |

</div>

```php
require_once __DIR__ . '/apiir/services/call-otp-alt.php';

$result = apiir_call_otp_alt('1234', '09121112222');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'] ? 'تماس ثبت شد' : 'تماس ثبت نشد';
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
true
```

<div dir="rtl">

**نکته:** این سرویس تماس واقعی برقرار می‌کند. شبکه‌ی آن از `CallOTP` مجزا است.

### وب سرویس OTP پیامکی — SmsOTP

ارسال کد یا رمز یک‌بارمصرف پیامکی به تمامی شماره‌ها.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `code` | رشته | بله | کد یا رمز | `123456` |
| `mobile` | رشته | بله | شماره موبایل با قالب 09120001111 | `09120000000` |
| `template` | عدد صحیح | خیر | قالب پیامک؛ مقدارها در نکته آمده است | `1` |

</div>

```php
require_once __DIR__ . '/apiir/services/sms-otp.php';

$result = apiir_sms_otp('123456', '09120000000');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'] ? 'ارسال شد' : 'ارسال نشد';
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
true
```

<div dir="rtl">

**نکته:** این سرویس پیامک واقعی ارسال می‌کند. مقدارهای `template`: کد = ۰، کد ورود = ۱، کد تایید = ۲، رمز = ۳ و رمز ورود = ۴. برای افزودن خودکار نام کسب‌وکار به پایان پیامک، احراز سطح ۱ را با اینماد انجام دهید یا تیکت پشتیبانی ثبت کنید.

### ارسال پیامک خدماتی — SendSms

ارسال انواع پیامک با خط اختصاصی و خدماتی به فهرستی از شماره‌ها.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `message` | رشته | بله | متن پیامک | `بسته شما ارسال شد` |
| `mobiles` | آرایه | بله | فهرست شماره‌های موبایل | <code dir="ltr">["09120001111", "09120002222"]</code> |

</div>

```php
require_once __DIR__ . '/apiir/services/send-sms.php';

$result = apiir_send_sms('بسته شما ارسال شد', ['09120001111', '09120002222']);

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
1
```

<div dir="rtl">

**نکته:** این سرویس پیامک واقعی ارسال می‌کند. متن فارسی بدون تغییر ارسال می‌شود.

### احراز ویدئویی بایومتریک — VideoVerify

احراز هویت بایومتریک ویدئویی با تطبیق چهره، زنده‌سنجی و گفتار.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |
| `birthDate` | رشته | بله | تاریخ تولد شمسی با قالب 1370/1/1 | `1371/1/1` |
| `serialNumber` | رشته | بله | سریال پشت کارت ملی یا کد رهگیری رسید آن؛ دست‌کم ۵ نویسه | `i1R8389398` |
| `videoBase64` | رشته | بله | ویدئوی سلفی با قالب Base64، حداکثر ۵ مگابایت | `Base64` |
| `speechText` | رشته | بله | متنی که کاربر هنگام ضبط ویدئو می‌خواند؛ دست‌کم ۱۰ نویسه | `بهار فصل شگوفه هاست` |
| `matchingThreshold` | عدد صحیح | خیر | حد آستانه‌ی تطبیق چهره | `80` |
| `livenessThreshold` | عدد صحیح | خیر | حد آستانه‌ی زنده‌سنجی | `80` |
| `speechThreshold` | عدد صحیح | خیر | حد آستانه‌ی تطبیق گفتار | `50` |

</div>

```php
require_once __DIR__ . '/apiir/services/video-verify.php';

$video  = base64_encode(file_get_contents('selfie.mp4'));
$result = apiir_video_verify('0010007700', '1371/1/1', 'i1R8389398', $video, 'بهار فصل شگوفه هاست');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['isPassed'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "matchingScore": 95,
  "isMatch": true,
  "livenessScore": 85,
  "isLiveness": true,
  "speechScore": 55,
  "isSpeechMatched": true,
  "isPassed": true
}
```

<div dir="rtl">

**نکته:** سه حد آستانه اختیاری‌اند و بدون مقدار ارسال نمی‌شوند.

### استعلام دارنده اینماد — Enamad

استعلام وضعیت نماد اعتماد الکترونیکی یک وب‌سایت.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `domain` | رشته | بله | نام دامنه | `mci.ir` |

</div>

```php
require_once __DIR__ . '/apiir/services/enamad.php';

$result = apiir_enamad('mci.ir');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['title'], ' | ', $result['data']['expDate'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "domain": "...",
  "title": "...",
  "province": "...",
  "city": "...",
  "star": 0,
  "addDate": "...",
  "expDate": "..."
}
```

<div dir="rtl">

**نکته:** نام دامنه را بدون <code dir="ltr">http://</code> و `www` بنویسید.

### استعلام معافیت تحصیلی — EducationalExemption

استعلام وضعیت معافیت تحصیلی و تاریخ شروع و پایان آن.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |

</div>

```php
require_once __DIR__ . '/apiir/services/educational-exemption.php';

$result = apiir_educational_exemption('0010007700');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['requestStatusDescription'], ' | ', $result['data']['exemptionEndDate'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "requestStatusCode": "1",
  "requestStatusDescription": "دارای معافیت تحصیلی",
  "educationStartDate": "1400/07/01",
  "exemptionEndDate": "1404/06/31",
  "graduationEndDate": "1404/04/31"
}
```

<div dir="rtl">

### استعلام تعطیلی امروز — IsHoliday

تعیین تعطیل بودن امروز برای اجرا یا توقف سرویس‌ها.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `weekend` | بولی | خیر | تعطیلات آخر هفته هم در نظر گرفته شود | `true` |

</div>

```php
require_once __DIR__ . '/apiir/services/is-holiday.php';

$result = apiir_is_holiday();

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'] ? 'امروز تعطیل است' : 'امروز تعطیل نیست';
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
true
```

<div dir="rtl">

### سرویس رمز OTP دریافت مشخصات و مدل خودرو — VehicleInfoOtp

ارسال کد یک‌بارمصرف به مالک خودرو، پیش‌نیاز `VehicleInfo`.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی مالک خودرو | `0012345678` |
| `cardNumber` | رشته | بله | شماره بارکد پشت کارت خودرو | `123456789` |
| `documentNumber` | رشته | بله | شماره سند خودرو | `متن خالی` |

</div>

```php
require_once __DIR__ . '/apiir/services/vehicle-info-otp.php';

$result = apiir_vehicle_info_otp('0012345678', '123456789', '');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo 'کد برای مالک خودرو ارسال شد';
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{}
```

<div dir="rtl">

**نکته:** کد یک‌بارمصرف واقعی برای مالک خودرو ارسال می‌شود. یکی از دو مقدار شماره کارت یا شماره سند کافی است؛ برای دیگری متن خالی بفرستید. سپس کد را در `VehicleInfo` به کار ببرید.

### احراز مالکیت و مشخصات و مدل خودرو — VehicleInfo

استعلام مدل، سیستم، کاربری و رنگ خودرو با کد یک‌بارمصرف مالک.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |
| `otpCode` | رشته | بله | کد یک‌بارمصرفی که `VehicleInfoOtp` برای مالک فرستاده است | `12345` |

</div>

```php
require_once __DIR__ . '/apiir/services/vehicle-info.php';

$result = apiir_vehicle_info('0010007700', '12345');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['model'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "model": "1400",
  "tip": {
    "code": "101",
    "description": "TU5"
  },
  "system": {
    "code": "12",
    "description": "پژو"
  },
  "usage": {
    "code": "1",
    "description": "شخصی"
  },
  "subUsage": {
    "code": "1",
    "description": "سواری"
  },
  "color": {
    "code": "1",
    "description": "سفید"
  }
}
```

<div dir="rtl">

**نکته:** ابتدا `VehicleInfoOtp` را فراخوانی کنید تا کد برای مالک خودرو ارسال شود.

### وب سرویس بگراند پویا برنامه — Wallpaper

دریافت روزانه‌ی تصویر پس‌زمینه‌ی جدید برای نرم‌افزار یا سایت.

این سرویس ورودی ندارد.

</div>

```php
require_once __DIR__ . '/apiir/services/wallpaper.php';

$result = apiir_wallpaper();

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
"..."
```

<div dir="rtl">

### وب سرویس تشخیص موقعیت IP — IPLocation

دریافت موقعیت جغرافیایی یک IP.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `ip` | رشته | بله | نشانی IP نسخه‌ی ۴ | `5.212.154.19` |

</div>

```php
require_once __DIR__ . '/apiir/services/ip-location.php';

$result = apiir_ip_location('5.212.154.19');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['country'], ' | ', $result['data']['city'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "query": "5.212.154.19",
  "status": "success",
  "country": "Iran",
  "countryCode": "IR",
  "region": "30",
  "regionName": "Tehran Province",
  "city": "Tehran",
  "zip": "13243676865",
  "lat": 35.1327,
  "lon": 50.2916,
  "timezone": "Asia/Tehran",
  "isp": "Mobile Communication Company of Iran",
  "org": "Mobile Communication Company",
  "as": "AS197207 Mobile Communication Company of Iran PLC"
}
```

<div dir="rtl">

### اعتبار سنجی ایمیل — CheckEmail

استعلام صحت آدرس و فعال بودن یک ایمیل.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `email` | رشته | بله | نشانی ایمیل | `info@api.ir` |

</div>

```php
require_once __DIR__ . '/apiir/services/check-email.php';

$result = apiir_check_email('info@api.ir');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'] ? 'ایمیل معتبر است' : 'ایمیل معتبر نیست';
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
true
```

<div dir="rtl">

### وب سرویس تشخیص IP ایرانی — IPIsIran

تشخیص ایرانی بودن IP کاربر.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `ip` | رشته | بله | نشانی IP نسخه‌ی ۴ | `192.168.1.1` |

</div>

```php
require_once __DIR__ . '/apiir/services/ip-is-iran.php';

$result = apiir_ip_is_iran('192.168.1.1');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'] ? 'آی‌پی ایرانی است' : 'آی‌پی ایرانی نیست';
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
true
```

<div dir="rtl">

### وب سرویس دریافت IP برنامه (کلاینت) — MyIP

دریافت IP برنامه برای بررسی اتصال و تنظیم محدودیت IP کلیدها.

این سرویس ورودی ندارد.

</div>

```php
require_once __DIR__ . '/apiir/services/my-ip.php';

$result = apiir_my_ip();

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
"5.212.154.19"
```

<div dir="rtl">

**نکته:** از این مقدار برای تنظیم «محدودیت IP» کلید در پنل استفاده کنید.

### استعلام شبا با شماره حساب — BankAccountInfo

استعلام شماره شبای متعلق به یک شماره حساب بانکی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `accountNumber` | رشته | بله | شماره حساب بانکی | `3022.100.18878774.1` |
| `bankCode` | رشته | خیر | کد سه‌رقمی بانک؛ فهرست کدها در نکته آمده است | `012` |

</div>

```php
require_once __DIR__ . '/apiir/services/bank-account-info.php';

$result = apiir_bank_account_info('3022.100.18878774.1');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['iban'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "iban": "IR820540102680020817909002",
  "active": true,
  "owners": [
    "..."
  ]
}
```

<div dir="rtl">

**نکته:** کد بانک‌ها: مرکزی 010، صنعت و معدن 011، ملت 012، رفاه 013، مسکن 014، سپه 015، کشاورزی 016، ملی 017، تجارت 018، صادرات 019، توسعه صادرات 020، پست بانک 021، توسعه تعاون 022، کارآفرین 053، پارسیان 054، اقتصاد نوین 055، سامان 056، پاسارگاد 057، سرمایه 058، سینا 059، مهر ایران 060، شهر 061، آینده 062، گردشگری 064، دی 066، ایران زمین 069، رسالت 070، ملل 075 و خاورمیانه 080.

### استعلام مشخصات کارت بانکی — BankCardInfo

استعلام نام دارنده، شماره شبا و شماره حساب از شماره کارت.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `cardNumber` | رشته | بله | شماره کارت بانکی ۱۶ رقمی | `6037990000000000` |

</div>

```php
require_once __DIR__ . '/apiir/services/bank-card-info.php';

$result = apiir_bank_card_info('6037990000000000');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['name'], ' | ', $result['data']['iban'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "name": "امیر تبریزی",
  "iban": "IR820540102680020817909002",
  "accountNumber": "122.344.1234567890.1"
}
```

<div dir="rtl">

**نکته:** شماره کارت را بدون فاصله بفرستید.

### استعلام نام مالک کارت بانکی — CardInfo

استعلام نام صاحب یک کارت بانکی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `cardNumber` | رشته | بله | شماره کارت بانکی ۱۶ رقمی | `6037990000000000` |

</div>

```php
require_once __DIR__ . '/apiir/services/card-info.php';

$result = apiir_card_info('6037990000000000');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['name'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "name": "بانک ملت"
}
```

<div dir="rtl">

**نکته:** شماره کارت را بدون فاصله بفرستید.

### سرویس تبدیل کارت به شبا — CardToIban

دریافت مشخصات شبای یک کارت بانکی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `cardNumber` | رشته | بله | شماره کارت بانکی ۱۶ رقمی | `6037990000000000` |

</div>

```php
require_once __DIR__ . '/apiir/services/card-to-iban.php';

$result = apiir_card_to_iban('6037990000000000');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['iban'], ' | ', $result['data']['bankName'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "name": "علی رضایی",
  "iban": "IR820540102680020817909002",
  "bankName": "بانک ملت"
}
```

<div dir="rtl">

**نکته:** شماره کارت را بدون فاصله بفرستید.

### استعلام نام دارنده شبا — IbanInfo

استعلام نام شخص، نام بانک و فعال بودن شبا.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `iban` | رشته | بله | شماره شبا ۲۶ نویسه‌ای با پیشوند IR | `IR820540102680020817909002` |

</div>

```php
require_once __DIR__ . '/apiir/services/iban-info.php';

$result = apiir_iban_info('IR820540102680020817909002');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['name'], ' | ', $result['data']['bankName'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "name": "علی رضایی",
  "bankName": "بانک ملت",
  "active": true
}
```

<div dir="rtl">

### استعلام شخص حقوقی — CompanyInfo

استعلام اطلاعات ثبتی شخص حقوقی با شناسه ملی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalID` | رشته | بله | شناسه ملی شرکت | `14007650912` |

</div>

```php
require_once __DIR__ . '/apiir/services/company-info.php';

$result = apiir_company_info('14007650912');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['name'], ' | ', $result['data']['registerDate'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "companyType": "شرکت سهامی خاص",
  "name": "شرکت نمونه",
  "nationalID": 14000567890,
  "registerNumber": 12345,
  "registerDate": "1400/01/01",
  "active": true,
  "address": "تهران، خیابان انقلاب، پلاک 12",
  "postalCode": "1234567890",
  "province": "تهران",
  "city": "تهران",
  "endDate": "..."
}
```

<div dir="rtl">

### استعلام اعضای هیئت مدیره — CompanyMembers

فهرست اعضای هیئت مدیره و سهامداران شرکت با سمت‌ها.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalID` | رشته | بله | شناسه ملی شرکت | `14007650912` |

</div>

```php
require_once __DIR__ . '/apiir/services/company-members.php';

$result = apiir_company_members('14007650912');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

foreach ($result['data']['boardMembers'] ?? [] as $item) {
    echo $item['roleName'], PHP_EOL;
}
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "boardMembers": [
    {
      "nationalID": "0010007700",
      "firstName": "علی",
      "lastName": "رضایی",
      "roleCode": 1,
      "roleName": "مدیرعامل"
    }
  ],
  "shareHolders": [
    {
      "nationalID": "0010007700",
      "firstName": "علی",
      "lastName": "رضایی",
      "percentage": 0.1
    }
  ]
}
```

<div dir="rtl">

### استعلام اگهی های روزنامه رسمی — CompanyNewspapers

استعلام آگهی‌های منتشرشده‌ی شرکت در روزنامه‌های رسمی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalID` | رشته | بله | شناسه ملی شرکت | `14007650912` |

</div>

```php
require_once __DIR__ . '/apiir/services/company-newspapers.php';

$result = apiir_company_newspapers('14007650912');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

foreach ($result['data'] ?? [] as $item) {
    echo $item['title'], PHP_EOL;
}
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
[
  {
    "newsID": 127530479,
    "title": "14007650912",
    "nationalID": "14007650912",
    "description": "به استناد صورتجلسه هییت مدیره مورخ 1400/9/9 تصمیمات ذیل اتخاذ شد...",
    "capital": 500000000,
    "publicationDate": "1404/01/01",
    "number": "12345",
    "city": "تهران",
    "page": 24,
    "letterDate": "1404/01/02",
    "letterNumber": "140330919101129712"
  }
]
```

<div dir="rtl">

**نکته:** فهرست ممکن است خالی باشد.

### استعلام صاحبین حق امضا شرکت‌ها — CompanySignatories

فهرست صاحبان حق امضای شرکت طبق روزنامه رسمی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalID` | رشته | بله | شناسه ملی شرکت | `14000567890` |

</div>

```php
require_once __DIR__ . '/apiir/services/company-signatories.php';

$result = apiir_company_signatories('14000567890');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['title'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "allowedTopics": "کلیه اوراق اسناد بهادار تعهد آور شرکت ...",
  "signholders": {
    "obligatorySignature": [
      {
        "name": "علی رضایی",
        "title": "مدیرعامل",
        "obligatoryStatus": true,
        "personID": "0010007700"
      }
    ],
    "normalSignature": [
      {
        "name": "مریم حسینی",
        "title": "مدیر مالی",
        "normalStatus": true,
        "personID": "0010007701"
      }
    ],
    "obligatoryAndNormalSignature": [
      {
        "name": "حسن کاظمی",
        "title": "عضو هیئت مدیره",
        "personID": "0010007702"
      }
    ]
  },
  "signatureFullText": "کلیه اوراق اسناد بهادار تعهد آور شرکت از قبیل چک سفته بروات قراردادها عقود اسلامی همچنین کلیه نامه‌های عادی اداری با امضا ...",
  "newspaperDate": "2025-01-01T00:00:00",
  "newsletterDate": "2025-01-02T00:00:00",
  "title": "دیجی یکالا",
  "boardMembers": [
    {
      "startDate": "2025-01-01T00:00:00",
      "endDate": "2025-12-31T00:00:00",
      "byNewsID": 3001,
      "person": {
        "title": "علی رضایی",
        "nationalCode": "0055454333"
      },
      "position": {
        "title": "مدیر عامل و عضو هییت مدیره",
        "firstRole": "عضو هیئت مدیره",
        "secondRole": "مدیرعامل"
      }
    }
  ]
}
```

<div dir="rtl">

### استعلام پرونده ها مالیاتی — TaxRecords

استعلام پرونده‌های مالیاتی و وضعیت ثبت‌نام اشخاص حقیقی و حقوقی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `inquiryCode` | رشته | بله | شماره ملی، شناسه ملی، شماره فراگیر، شماره رهگیری یا شماره اقتصادی | `14007650912` |

</div>

```php
require_once __DIR__ . '/apiir/services/tax-records.php';

$result = apiir_tax_records('14007650912');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

foreach ($result['data']['records'] ?? [] as $item) {
    echo $item['name'], PHP_EOL;
}
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "records": [
    {
      "name": "شرکت سهامی پتروپارس",
      "economicCode": "14000567890",
      "registrationStatus": "فعال",
      "registrationStep": "گام 4"
    }
  ]
}
```

<div dir="rtl">

### تبدیل لوکیشن به آدرس — GeoToAddress

تبدیل مختصات جغرافیایی به استان، شهر و آدرس.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `latitude` | عدد اعشاری | بله | مختصات Latitude | `35.6892` |
| `longitude` | عدد اعشاری | بله | مختصات Longitude | `51.389` |

</div>

```php
require_once __DIR__ . '/apiir/services/geo-to-address.php';

$result = apiir_geo_to_address(35.6892, 51.389);

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['city'], ' | ', $result['data']['address'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "province": "تهران",
  "city": "تهران",
  "address": "تهران، خیابان انقلاب، پلاک 12"
}
```

<div dir="rtl">

### سرویس استعلام کدپستی — PostalCodeInfo

استعلام آدرس دقیق یک کد پستی از پست.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `postalCode` | رشته | بله | کد پستی ۱۰ رقمی | `1234567890` |

</div>

```php
require_once __DIR__ . '/apiir/services/postal-code-info.php';

$result = apiir_postal_code_info('1234567890');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['address'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "province": "تهران",
  "city": "تهران",
  "town": "مرکز",
  "district": "1",
  "street": "انقلاب",
  "street2": "12",
  "number": "10",
  "floor": "1",
  "sideFloor": "شرقی",
  "buildingName": "ساختمان نمونه",
  "description": "بدون توضیح",
  "address": "تهران تهران خیابان استاد مطهری ..."
}
```

<div dir="rtl">

### سرویس استعلام کدپستی نسخه Pro — PostalCodePro

استعلام آدرس دقیق کد پستی به‌همراه موقعیت جغرافیایی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `postalCode` | رشته | بله | کد پستی ۱۰ رقمی | `1234567890` |

</div>

```php
require_once __DIR__ . '/apiir/services/postal-code-pro.php';

$result = apiir_postal_code_pro('1234567890');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['address'], ' | ', $result['data']['mapUrl'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "province": "تهران",
  "city": "تهران",
  "town": "مرکز",
  "district": "1",
  "street": "انقلاب",
  "street2": "12",
  "number": "10",
  "floor": "1",
  "sideFloor": "شرقی",
  "buildingName": "ساختمان نمونه",
  "description": "بدون توضیح",
  "address": "تهران تهران خیابان استاد مطهری ...",
  "mapUrl": "https://maps.google.com/?q==34.6892,55.3890",
  "lat": 35.6892,
  "long": 51.389
}
```

<div dir="rtl">

### سرویس رهیگیری بسته پستی — PostalTracking

پیگیری وضعیت و رویدادهای مرسوله‌ی پستی با کد رهگیری.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `trackingCode` | رشته | بله | کد رهگیری مرسوله | `1234567890` |

</div>

```php
require_once __DIR__ . '/apiir/services/postal-tracking.php';

$result = apiir_postal_tracking('1234567890');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

foreach ($result['data']['details'] ?? [] as $item) {
    echo $item['event'], PHP_EOL;
}
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "postType": "سفارشی",
  "sourcePostOffice": "دفتر پست مرکزی تهران",
  "source": "تهران",
  "destination": "مشهد",
  "senderName": "علی رضایی",
  "receiverName": "سارا احمدی",
  "sourcePostalCode": "1234567890",
  "destinationPostalCode": "0987654321",
  "weight": "500 گرم",
  "totalAmount": "150000 ریال",
  "details": [
    {
      "date": "1403/01/15",
      "event": "تحویل در مرکز پستی",
      "id": "123456",
      "postalNode": "تهران، مرکز پستی شمال",
      "time": "14:30"
    }
  ]
}
```

<div dir="rtl">

**نکته:** فیلد `details` فهرست رویدادهای مسیر مرسوله است.

### سرویس دریافت لوکیشن با کدپستی — PostalCodeLocation

دریافت موقعیت جغرافیایی یک کد پستی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `postalCode` | رشته | بله | کد پستی ۱۰ رقمی | `1234567890` |

</div>

```php
require_once __DIR__ . '/apiir/services/postal-code-location.php';

$result = apiir_postal_code_location('1234567890');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['mapUrl'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "mapUrl": "https://maps.google.com/?q=34.6892,55.3890",
  "lat": 35.6892,
  "long": 51.389
}
```

<div dir="rtl">

### وب سرویس Chat GPT — ChatGPT

دسترسی به GPT نسخه ۴ برای پردازش متن.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `command` | رشته | بله | نام دستور | `GenerateSummary` |
| `data` | رشته | بله | متن ورودی | `متن نمونه برای پردازش` |
| `temperature` | عدد اعشاری | خیر | مقدار temperature مدل، عدد اعشاری | `1` |

</div>

```php
require_once __DIR__ . '/apiir/services/chat-gpt.php';

$result = apiir_chat_gpt('GenerateSummary', 'متن نمونه برای پردازش');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
"..."
```

<div dir="rtl">

**نکته:** در `command` نام دستور (مانند `GenerateSummary`) و در `data` متن ورودی را بفرستید.

### تبدیل متن به صوت با هوش مصنوعی بومی — TextToSpeech

تبدیل متن کوتاه به صوت با هوش مصنوعی بومی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `text` | رشته | بله | متن کوتاه برای تبدیل به صوت | `سلام، خوش آمدید` |
| `male` | بولی | بله | صدای گوینده‌ی آقا `true` و خانم `false` | `true` |
| `ttsEngine` | عدد صحیح | بله | موتور تبدیل؛ مقدارها در نکته آمده است | `1` |

</div>

```php
require_once __DIR__ . '/apiir/services/text-to-speech.php';

$result = apiir_text_to_speech('سلام، خوش آمدید', true, 1);

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
"..."
```

<div dir="rtl">

**نکته:** مقدارهای `ttsEngine`: موتور هوشمند = ۱، موتور با هوش مصنوعی بومی = ۲ و هوش مصنوعی خارجی = ۳.

### استعلام سامانه ثنا — Sana

استعلام داشتن یا نداشتن شماره ثنا برای شخص حقیقی یا حقوقی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی یا شناسه ملی | `0010007700` |
| `isCompany` | بولی | بله | شخص حقوقی `true` و شخص حقیقی `false` | `false` |

</div>

```php
require_once __DIR__ . '/apiir/services/sana.php';

$result = apiir_sana('0010007700', false);

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data'] ? 'ثبت‌نام ثنا دارد' : 'ثبت‌نام ثنا ندارد';
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
true
```

<div dir="rtl">

**نکته:** برای شخص حقوقی، `true` را در `isCompany` بدهید.

### استعلام تعداد چک برگشتی — UnpaidCheque

استعلام تعداد و مبلغ چک‌های برگشتی (سطح ۲).

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |

</div>

```php
require_once __DIR__ . '/apiir/services/unpaid-cheque.php';

$result = apiir_unpaid_cheque('0010007700');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['count'], ' | ', $result['data']['sumAmount'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "count": 0,
  "sumAmount": 250000000,
  "sumBouncedAmount": 250000000
}
```

<div dir="rtl">

**نکته:** این سرویس به کسب‌وکارهای سطح ۲ ارائه می‌شود.

### استعلام تعداد چک برگشتی Lite — UnpaidChequeLite

استعلام فقط تعداد چک‌های برگشتی فرد.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |

</div>

```php
require_once __DIR__ . '/apiir/services/unpaid-cheque-lite.php';

$result = apiir_unpaid_cheque_lite('0010007700');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['count'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "count": 0
}
```

<div dir="rtl">

### استعلام تعداد چک برگشتی پرو — UnpaidChequePro

استعلام تعداد، مبلغ و فهرست چک‌های برگشتی با شعبه.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |

</div>

```php
require_once __DIR__ . '/apiir/services/unpaid-cheque-pro.php';

$result = apiir_unpaid_cheque_pro('0010007700');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

foreach ($result['data']['chequeList'] ?? [] as $item) {
    echo $item['amount'], PHP_EOL;
}
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "nationalCode": "0012345678",
  "legalId": "10101234567",
  "name": "رضا محمدی",
  "count": 0,
  "chequeList": [
    {
      "accountNumber": "IR120180000000123456789012",
      "amount": "250000000",
      "bouncedAmount": "250000000",
      "bankCode": "18",
      "branchCode": "00125",
      "branchDescription": "بانک تجارت - شعبه مرکزی",
      "dishonoringBranchName": "بانک تجارت - شعبه ولیعصر",
      "dishonorReason": "حساب دارای کسری موجودی است.",
      "branchCodeBounced": "00151",
      "chequeDate": "14030120",
      "backDate": "14030122",
      "chequeID": "1234567890123456",
      "chequeNumber": "0001234567"
    }
  ]
}
```

<div dir="rtl">

**نکته:** این سرویس به شرکت‌ها و سازمان‌ها ارائه می‌شود.

### استعلام رنگ چک صیادی — ChequeColor

استعلام رنگ چک صیادی برای سنجش ریسک معامله.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی یا شناسه ملی | `0010007700` |
| `isCompany` | بولی | بله | شخص حقوقی `true` و شخص حقیقی `false` | `false` |

</div>

```php
require_once __DIR__ . '/apiir/services/cheque-color.php';

$result = apiir_cheque_color('0010007700', false);

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['chequeColor'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "chequeColor": "سفید",
  "chequeColorCode": 1
}
```

<div dir="rtl">

**نکته:** مقدارهای `chequeColorCode`: سفید = ۱، زرد = ۲، نارنجی = ۳، قهوه‌ای = ۴ و قرمز = ۵.

### استعلام مشخصات چک صیادی — ChequeInfo

استعلام مشخصات کامل چک صیادی با شناسه چک.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `chequeID` | رشته | بله | شناسه چک صیادی | `111110010007700` |

</div>

```php
require_once __DIR__ . '/apiir/services/cheque-info.php';

$result = apiir_cheque_info('111110010007700');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['name'], ' | ', $result['data']['iban'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "iban": "IR820540102680020817909002",
  "issuedDate": "1403/01/15",
  "expirationDate": "1406/01/15",
  "serialNumber": "12345678",
  "seriesNumber": "987654",
  "chequeType": "BANS",
  "branchCode": "1026",
  "name": "علی محمدی"
}
```

<div dir="rtl">

**نکته:** مقدارهای `chequeType`: عادی `BANS`، الکترونیک `CHD`، موردی `CHS` و بانکی `CHT`.

### استعلام اعتبار مجوز شغلی — License

استعلام اعتبار مجوز شغلی (پروانه کسب) با کد پیگیری.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `trackingCode` | رشته | بله | کد پیگیری مجوز | `BL123456` |

</div>

```php
require_once __DIR__ . '/apiir/services/license.php';

$result = apiir_license('BL123456');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['title'], ' | ', $result['data']['expireDate'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "title": "خدمات نرم افزاری",
  "trackingCode": "BL123456",
  "isuuer": "اتاق اصناف",
  "fullName": "علی رضایی",
  "fatherName": "محمد",
  "nationalCode": "0010007700",
  "phone": "09120000000",
  "issueDate": "1402/01/01",
  "expireDate": "1402/01/01",
  "province": "تهران",
  "city": "تهران",
  "address": "",
  "postalCode": ""
}
```

<div dir="rtl">

### استعلام اعتبار پروانه پزشکی — MedicalLicense

استعلام اعتبار پروانه پزشکی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `medicalCode` | رشته | بله | کد پیگیری مجوز | `BL123456` |

</div>

```php
require_once __DIR__ . '/apiir/services/medical-license.php';

$result = apiir_medical_license('BL123456');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['firstName'], ' | ', $result['data']['lastName'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "firstName": "علی",
  "lastName": "محمدی",
  "medicalCode": "123456",
  "degree": "پزشک عمومی",
  "city": "تهران",
  "membershipType": "عضو اصلی",
  "licenses": [
    {
      "licenseType": "مجوز فعالیت",
      "licenseCity": "تهران",
      "relatedDegree": "پزشک عمومی",
      "expireDate": "1404/12/29",
      "qrCodeBase64": "iVBORw0KGgoAAAANSUhEUgAAAAUA...",
      "isActive": false
    }
  ]
}
```

<div dir="rtl">

### استعلام تسهیلات فعال بانکی — ActiveLoans

استعلام تسهیلات و وام‌های فعال، مانده بدهی و معوقات.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی یا شناسه ملی | `0010007700` |

</div>

```php
require_once __DIR__ . '/apiir/services/active-loans.php';

$result = apiir_active_loans('0010007700');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['count'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "count": 3,
  "info": {
    "nationalCode": "0012345678",
    "name": "علی طهرانی",
    "totalAmount": 2500000000,
    "debtTotalAmount": 1450000000,
    "pastExpiredTotalAmount": 320000000,
    "deferredTotalAmount": 180000000,
    "suspiciousTotalAmount": 95000000,
    "dishonored": 120000000
  }
}
```

<div dir="rtl">

### استعلام وضعیت پاسپورت — PassportStatus

استعلام اعتبار و وضعیت گذرنامه‌ی فرد.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |
| `mobile` | رشته | بله | شماره موبایل با قالب 09120001111 | `09120000000` |

</div>

```php
require_once __DIR__ . '/apiir/services/passport-status.php';

$result = apiir_passport_status('0010007700', '09120000000');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['passportStatus'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "hasRequest": false,
  "requestStatus": "ثبت نشده",
  "requestDate": "1404/01/01",
  "postalTrackingCode": "PT123456789",
  "hasPassport": false,
  "passportNumber": "A12345678",
  "issueDate": "1404/01/15",
  "expirationDate": "1414/01/15",
  "passportStatus": "فعال",
  "personFound": true
}
```

<div dir="rtl">

### استعلام نمره منفی گواهینامه — DrivingScore

استعلام نمره منفی گواهینامه و اجازه‌ی رانندگی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |
| `mobile` | رشته | بله | شماره موبایل با قالب 09120001111 | `09120000000` |
| `licenseNumber` | رشته | بله | شماره گواهینامه | `20983905093` |

</div>

```php
require_once __DIR__ . '/apiir/services/driving-score.php';

$result = apiir_driving_score('0010007700', '09120000000', '20983905093');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['licenseNumber'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "licenseNumber": "20983905093",
  "negativeScore": 3,
  "drivePermission": true
}
```

<div dir="rtl">

### استعلام گواهینامه رانندگی جدید — DrivingLicense

استعلام اعتبار گواهینامه رانندگی (نسخه جدید).

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی یا شناسه ملی | `0010007700` |
| `mobile` | رشته | بله | شماره موبایل با قالب 09120001111 | `09120000000` |

</div>

```php
require_once __DIR__ . '/apiir/services/driving-license.php';

$result = apiir_driving_license('0010007700', '09120000000');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

foreach ($result['data']['licenses'] ?? [] as $item) {
    echo $item['licenseType'], PHP_EOL;
}
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "licenses": [
    {
      "nationalCode": "0012345678",
      "firstName": "علی",
      "lastName": "رضایی",
      "licenseNumber": "9901234567",
      "licenseStatus": "تحویل به پست",
      "licenseType": "پایه سوم",
      "requestDate": "1404/01/01",
      "confirmDate": "1404/01/02",
      "issueDate": "1404/01/03",
      "printDate": "1404/01/03",
      "validityYears": "10",
      "postalBarcode": "12345678901234567890"
    }
  ]
}
```

<div dir="rtl">

### استعلام خدمت سربازی — MilitaryStatus

استعلام وضعیت نظام وظیفه با کد ملی و تاریخ تولد.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0012345678` |
| `birthDate` | رشته | بله | تاریخ تولد شمسی با قالب 1370/05/20 | `1370/05/20` |

</div>

```php
require_once __DIR__ . '/apiir/services/military-status.php';

$result = apiir_military_status('0012345678', '1370/05/20');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['isAllowed'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "isAllowed": false
}
```

<div dir="rtl">

### استعلام پلاک های فعال پرو — ActivePlatesPro

فهرست پلاک‌های فعال فرد فقط با کد ملی، همراه با محل شماره‌گذاری.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0057684356` |

</div>

```php
require_once __DIR__ . '/apiir/services/active-plates-pro.php';

$result = apiir_active_plates_pro('0057684356');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

foreach ($result['data'] ?? [] as $item) {
    echo $item['plateNumber'], PHP_EOL;
}
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
[
  {
    "plateID": "123456",
    "plateStatus": {
      "id": 1,
      "description": "فعال"
    },
    "detachDate": null,
    "plateCode": "110121111",
    "plateNumber": "ایران 11 – 1111 ب 11",
    "numberingPlaceCode": "10",
    "numberingPlaceDescription": "تهران"
  }
]
```

<div dir="rtl">

**نکته:** فهرست ممکن است خالی باشد.

### استعلام پلاک های فعال — ActivePlates

فهرست پلاک‌های فعال فرد با وضعیت فک و تاریخ.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0057684356` |
| `mobile` | رشته | بله | شماره موبایل با قالب 09120001111 | `09121119999` |

</div>

```php
require_once __DIR__ . '/apiir/services/active-plates.php';

$result = apiir_active_plates('0057684356', '09121119999');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

foreach ($result['data'] ?? [] as $item) {
    echo $item['plateNumber'], PHP_EOL;
}
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
[
  {
    "nationalCode": "0057684356",
    "plateNumber": "ایران 68 - 245 ج 12",
    "revoked": false,
    "revokedDate": "1401/1/1 13:23:40",
    "revokedDescription": "شماره گذاری تهران - دارای مالک - پلاک آزاد",
    "serialNumber": "10100448779921"
  }
]
```

<div dir="rtl">

**نکته:** فهرست ممکن است خالی باشد.

### استعلام تاریخچه پلاک — PlateHistory

تاریخچه‌ی پلاک، مدل خودرو و تاریخ نصب و فک.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |
| `plateNumber` | رشته | بله | پلاک خودرو | `ایران 11 – 1111 ب 11` |

</div>

```php
require_once __DIR__ . '/apiir/services/plate-history.php';

$result = apiir_plate_history('0010007700', 'ایران 11 – 1111 ب 11');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

foreach ($result['data']['plateHistory'] ?? [] as $item) {
    echo $item['installDate'], PHP_EOL;
}
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "plateHistory": [
    {
      "vehicleSystem": "پژو",
      "vehicleType": "206 تیپ 5",
      "installDate": "1402/01/01",
      "detachDate": "1403/01/01",
      "vehicleModel": "1400"
    }
  ],
  "description": "دارای مالک - نصب برروی وسیله",
  "serialNumber": "123456789"
}
```

<div dir="rtl">

**نکته:** قالب پلاک: `ایران 11 – 1111 ب 11`.

### استعلام کارت و سند خودرو — VehicleDocument

استعلام وضعیت کارت خودرو و سند مالکیت.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |
| `plateNumber` | رشته | بله | پلاک خودرو | `ایران 11 – 1111 ب 11` |

</div>

```php
require_once __DIR__ . '/apiir/services/vehicle-document.php';

$result = apiir_vehicle_document('0010007700', 'ایران 11 – 1111 ب 11');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['cardIssuanceDate'], ' | ', $result['data']['documentIssuanceDate'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "cardStatus": {
    "code": "1",
    "description": "صادر شده"
  },
  "cardIssuanceDate": "1401/02/10",
  "cardPrintDate": "1401/02/12",
  "isSmartCard": true,
  "cardType": {
    "code": "1",
    "description": "کارت هوشمند"
  },
  "cardPostalBarcode": "123456789012345678901234",
  "documentStatus": 1,
  "documentIssuanceDate": "1401/02/10",
  "documentPrintDate": "1401/02/12",
  "documentType": {
    "code": "1",
    "description": "سند تک‌برگ"
  },
  "documentPostalBarcode": "123456789012345678901234"
}
```

<div dir="rtl">

**نکته:** قالب پلاک: `ایران 11 – 1111 ب 11`.

### وب سرویس معاینه فنی خودرو — TechnicalInspection

استعلام معاینه فنی خودرو یا موتورسیکلت و تاریخ انقضای آن.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `plateNumber` | رشته | بله | پلاک خودرو یا موتورسیکلت | `ایران 11 - 1111 ب 11` |

</div>

```php
require_once __DIR__ . '/apiir/services/technical-inspection.php';

$result = apiir_technical_inspection('ایران 11 - 1111 ب 11');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['statusDescription'], ' | ', $result['data']['expirationDate'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "vehicle": "سواری",
  "model": "1400",
  "statusDescription": "معتبر",
  "testType": "ادواری",
  "expirationDate": "1404/05/01"
}
```

<div dir="rtl">

**نکته:** پلاک خودرو ۹ رقمی و پلاک موتورسیکلت ۱۳ رقمی است.

### وب سرویس استعلام جمعی خلافی خودرو — VehicleViolationSummary

استعلام جمع خلافی‌های خودرو با شناسه قبض و پرداخت.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |
| `mobile` | رشته | بله | شماره موبایل با قالب 09120001111 | `09120001111` |
| `plateNumber` | رشته | بله | پلاک خودرو | `ایران 11 – 1111 ب 11` |

</div>

```php
require_once __DIR__ . '/apiir/services/vehicle-violation-summary.php';

$result = apiir_vehicle_violation_summary('0010007700', '09120001111', 'ایران 11 – 1111 ب 11');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['warningPrice'], ' | ', $result['data']['billID'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "plateChar": "ایران 11 – 1111 ب 11",
  "priceStatus": "دارای بدهی",
  "pageCount": 1,
  "billID": "1100151403410",
  "payID": "12500134",
  "warningPrice": "2500000",
  "inquiryPrice": "2500000",
  "enforcementInquiryNumber": "98765"
}
```

<div dir="rtl">

**نکته:** قالب پلاک: `ایران 11 – 1111 ب 11`. مبلغ‌ها به ریال است.

### وب سرویس استعلام خلافی خودرو — VehicleViolation

استعلام خلافی‌های خودرو با جزئیات هر تخلف.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `0010007700` |
| `mobile` | رشته | بله | شماره موبایل با قالب 09120001111 | `09120001111` |
| `plateNumber` | رشته | بله | پلاک خودرو | `ایران 11 – 1111 ب 11` |

</div>

```php
require_once __DIR__ . '/apiir/services/vehicle-violation.php';

$result = apiir_vehicle_violation('0010007700', '09120001111', 'ایران 11 – 1111 ب 11');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

foreach ($result['data']['warnings'] ?? [] as $item) {
    echo $item['finalPrice'], PHP_EOL;
}
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "warnings": [
    {
      "serialNumber": "987654321",
      "violationOccureDate": "1403/07/15",
      "violationOccureTime": "08:45",
      "violationDeliveryType": {
        "description": "دوربین"
      },
      "violationAddress": "تهران، بزرگراه همت",
      "violationType": {
        "code": "2008",
        "description": "سرعت غیرمجاز"
      },
      "finalPrice": "2500000",
      "billID": "1100151403410",
      "payID": "12500134",
      "hasImage": "1",
      "warningID": "1234",
      "investigationAbility": "0",
      "warningDetailID": "5678"
    }
  ],
  "plateDictation": "یازده ب یک‌صد و یازده ایران یازده",
  "plateChar": "ایران 11 – 1111 ب 11",
  "complaintStatus": "0",
  "complaintDescription": null,
  "updateDate": "1403/08/01",
  "inquiryDate": "1403/08/02",
  "inquiryTime": "10:30",
  "priceStatus": "دارای بدهی",
  "pageCount": 1,
  "trackingCode": "123456",
  "billID": "1100151403410",
  "payID": "12500134",
  "warningPrice": "2500000",
  "inquiryPrice": "2500000",
  "enforcementInquiryNumber": "98765",
  "warningId": "1234",
  "inquiryPriceDictation": "دو میلیون و پانصد هزار ریال"
}
```

<div dir="rtl">

**نکته:** قالب پلاک: `ایران 11 – 1111 ب 11`. مبلغ‌ها به ریال است.

### استعلام وضعیت اتباع — NationalityStatus

استعلام اعتبار کارت اتباع از مراجع انتظامی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `code` | رشته | بله | کد تبعه، متناسب با `codeType` | `121302310622` |
| `codeType` | عدد صحیح | بله | نوع کد؛ مقدارها در نکته آمده است | `2` |

</div>

```php
require_once __DIR__ . '/apiir/services/nationality-status.php';

$result = apiir_nationality_status('121302310622', 2);

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['firstName'], ' | ', $result['data']['lastName'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "id": 1,
  "uniqeCode": 12345678901234,
  "fidaCode": 987654321,
  "birthDate": "2025-12-31T00:00:00",
  "birthDatePersian": "1370/01/01",
  "firstName": "علی",
  "lastName": "رضایی",
  "fatherName": "محمد",
  "grandFatherName": "حسین",
  "gender": 1,
  "provinceID": 10,
  "province": "تهران",
  "nationalityID": 1,
  "nationalityName": "افغانستان",
  "status": 1,
  "familyID": 1234567890,
  "exit": true,
  "identityCode": 1234567890,
  "relative": 0,
  "education": 0,
  "isActive": true,
  "deleteAt": ""
}
```

<div dir="rtl">

**نکته:** مقدارهای `codeType`: کد شناسایی تبعه = ۱، فیدا = ۲، شناسه فراگیر ناجا = ۳ و کد یکتا = ۴.

### وب سرویس قبض آب — WatterBill

بررسی وضعیت پرداخت و بدهی قبض آب.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `billID` | رشته | بله | شناسه قبض | `1100151403410` |

</div>

```php
require_once __DIR__ . '/apiir/services/watter-bill.php';

$result = apiir_watter_bill('1100151403410');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['amount'], ' | ', $result['data']['payID'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "amount": 150000,
  "billID": "1100151403410",
  "payID": "987654321",
  "date": "1404/01/01"
}
```

<div dir="rtl">

**نکته:** املای نام سرویس همان املای رسمی OpenAPI است.

### وب سرویس قبض آب با جزئیات — WatterBillInfo

وضعیت پرداخت قبض آب به‌همراه مشخصات مشترک.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `billID` | رشته | بله | شناسه قبض | `1100151403410` |

</div>

```php
require_once __DIR__ . '/apiir/services/watter-bill-info.php';

$result = apiir_watter_bill_info('1100151403410');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['amount'], ' | ', $result['data']['payID'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "info": {
    "ownerName": "نسیم مطهری",
    "address": "تهران تهران خیایان مطهری",
    "postalCode": "1234567890",
    "usageType": "خانگی",
    "meterNumber": "987654",
    "fileNumber": "101",
    "city": "تهران",
    "capacity": 25,
    "previousReadDate": "1402/1/1",
    "currentReadDate": "1402/1/1",
    "currentConsumption": 150,
    "previousNumber": 1050,
    "currentNumber": 1150
  },
  "print": "...",
  "amount": 150000,
  "billID": "1100151403410",
  "payID": "987654321",
  "date": "1404/01/01"
}
```

<div dir="rtl">

**نکته:** املای نام سرویس همان املای رسمی OpenAPI است.

### وب سرویس قبض گاز — GasBill

بررسی وضعیت پرداخت و بدهی قبض گاز.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `billID` | رشته | بله | شناسه قبض | `1100151403410` |

</div>

```php
require_once __DIR__ . '/apiir/services/gas-bill.php';

$result = apiir_gas_bill('1100151403410');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['amount'], ' | ', $result['data']['payID'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "amount": 150000,
  "billID": "1100151403410",
  "payID": "987654321",
  "date": "1404/01/01"
}
```

<div dir="rtl">

### وب سرویس قبض گاز با جزئیات — GasBillInfo

وضعیت پرداخت قبض گاز به‌همراه مشخصات اشتراک.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `billID` | رشته | بله | شناسه اشتراک | `1100151403410` |

</div>

```php
require_once __DIR__ . '/apiir/services/gas-bill-info.php';

$result = apiir_gas_bill_info('1100151403410');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['amount'], ' | ', $result['data']['payID'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "info": {
    "ownerName": "نسیم مطهری",
    "address": "تهران تهران خیایان مطهری",
    "postalCode": "1234567890",
    "usageType": "خانگی",
    "meterNumber": "987654",
    "fileNumber": "101",
    "city": "تهران",
    "capacity": 25,
    "previousReadDate": "1402/1/1",
    "currentReadDate": "1402/1/1",
    "currentConsumption": 150,
    "previousNumber": 1050,
    "currentNumber": 1150
  },
  "print": "...",
  "amount": 150000,
  "billID": "1100151403410",
  "payID": "987654321",
  "date": "1404/01/01"
}
```

<div dir="rtl">

**نکته:** در این سرویس، `billID` شناسه اشتراک است.

### وب سرویس قبض برق — PowerBill

بررسی وضعیت پرداخت و بدهی قبض برق.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `billID` | رشته | بله | شناسه قبض | `1100151403410` |

</div>

```php
require_once __DIR__ . '/apiir/services/power-bill.php';

$result = apiir_power_bill('1100151403410');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['amount'], ' | ', $result['data']['payID'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "amount": 150000,
  "billID": "1100151403410",
  "payID": "987654321",
  "date": "1404/01/01"
}
```

<div dir="rtl">

### وب سرویس قبض برق با جزئیات — PowerBillInfo

وضعیت پرداخت قبض برق به‌همراه مشخصات مشترک.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `billID` | رشته | بله | شناسه قبض | `1100151403410` |

</div>

```php
require_once __DIR__ . '/apiir/services/power-bill-info.php';

$result = apiir_power_bill_info('1100151403410');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['amount'], ' | ', $result['data']['payID'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "info": {
    "ownerName": "نسیم مطهری",
    "address": "تهران تهران خیایان مطهری",
    "postalCode": "1234567890",
    "usageType": "خانگی",
    "meterNumber": "987654",
    "fileNumber": "101",
    "city": "تهران",
    "capacity": 25,
    "previousReadDate": "1402/1/1",
    "currentReadDate": "1402/1/1",
    "currentConsumption": 150,
    "previousNumber": 1050,
    "currentNumber": 1150
  },
  "print": "...",
  "amount": 150000,
  "billID": "1100151403410",
  "payID": "987654321",
  "date": "1404/01/01"
}
```

<div dir="rtl">

### وب سرویس قبض موبایل — MobileBill

بررسی وضعیت پرداخت و بدهی قبض موبایل.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `mobile` | رشته | بله | شماره موبایل | `09120000000` |

</div>

```php
require_once __DIR__ . '/apiir/services/mobile-bill.php';

$result = apiir_mobile_bill('09120000000');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['amount'], ' | ', $result['data']['payID'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "amount": 125000,
  "billID": "1100151403410",
  "payID": "12500134",
  "date": "1403/08/01"
}
```

<div dir="rtl">

### وب سرویس قبض تلفن ثابت — TelBill

بررسی وضعیت پرداخت و بدهی قبض تلفن ثابت.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `tel` | رشته | بله | شماره تلفن ثابت همراه با کد شهر | `02188001111` |

</div>

```php
require_once __DIR__ . '/apiir/services/tel-bill.php';

$result = apiir_tel_bill('02188001111');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['amount'], ' | ', $result['data']['payID'];
```

<div dir="rtl">

نمونه‌ی `data`:

</div>

```json
{
  "amount": 125000,
  "billID": "1100151403410",
  "payID": "12500134",
  "date": "1403/08/01"
}
```

<div dir="rtl">

---

## ۷. سناریوهای پرکاربرد

الگوی هر سناریو یکی است: بررسی ورودی، یک فراخوانی، بررسی `success` و سپس استفاده از `data`. اگر نتیجه ناموفق بود، برنامه پیام را نشان می‌دهد و متوقف می‌شود.

### ارسال کد تایید پیامکی — SmsOTP

کد با `random_int` ساخته و با زمان انقضا در نشست کاربر نگه‌داری می‌شود. بین دو ارسال ۱۲۰ ثانیه فاصله است.

</div>

```php
session_start();
require_once __DIR__ . '/apiir/services/sms-otp.php';

$mobile = $_POST['mobile'] ?? '';
if (!preg_match('/^09\d{9}$/', $mobile)) {
    exit('شماره موبایل درست نیست.');
}
if (time() - ($_SESSION['otp']['sent_at'] ?? 0) < 120) {
    exit('کمی بعد دوباره درخواست دهید.');
}

$code   = (string)random_int(100000, 999999);
$result = apiir_sms_otp($code, $mobile);

if (!$result['success'] || !$result['data']) {
    exit($result['message'] ?? 'کد ارسال نشد.');
}

$_SESSION['otp'] = ['code' => $code, 'sent_at' => time(), 'expires_at' => time() + 180];
echo 'کد تایید ارسال شد.';
```

<div dir="rtl">

هنگام بررسی کد، زمان انقضا را کنترل کنید و کد را پس از اولین استفاده‌ی موفق حذف کنید. کد را هرگز در پاسخ HTTP یا لاگ نیاورید.

### ارسال پیامک خدماتی — SendSms

شماره‌ها پیش از ارسال بررسی می‌شوند تا برای درخواست نادرست هزینه‌ای پرداخت نشود.

</div>

```php
require_once __DIR__ . '/apiir/services/send-sms.php';

$mobiles = ['09120001111', '09120002222'];
foreach ($mobiles as $mobile) {
    if (!preg_match('/^09\d{9}$/', $mobile)) {
        exit('شماره موبایل درست نیست: ' . $mobile);
    }
}

$result = apiir_send_sms('بسته شما ارسال شد', $mobiles);

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo 'پیامک ثبت شد. مقدار نتیجه: ' . $result['data'];
```

<div dir="rtl">

### نمایش نام دارنده‌ی شبا — IbanInfo

پیش از واریز وجه، نام دارنده و بانک شبا را به کاربر نشان دهید.

</div>

```php
require_once __DIR__ . '/apiir/services/iban-info.php';

$iban = strtoupper(trim($_POST['iban'] ?? ''));
if (!preg_match('/^IR\d{24}$/', $iban)) {
    exit('شماره شبا درست نیست.');
}

$result = apiir_iban_info($iban);

if (!$result['success'] || $result['data'] === null) {
    exit($result['message'] ?? 'اطلاعاتی پیدا نشد.');
}

$info = $result['data'];
echo 'دارنده: ' . htmlspecialchars($info['name'] ?? '-') . PHP_EOL;
echo 'بانک: ' . htmlspecialchars($info['bankName'] ?? '-') . PHP_EOL;
echo $info['active'] ? 'شبا فعال است.' : 'شبا فعال نیست.';
```

<div dir="rtl">

---

## ۸. بررسی اتصال و کلید

سرویس `Echo` رایگان است و ساختار پاسخ آن با بقیه یکسان است:

</div>

```php
require_once __DIR__ . '/apiir/services/echo.php';

$result = apiir_echo('علی');

if (!$result['success']) {
    exit($result['message'] ?: 'درخواست ناموفق بود.');
}

echo $result['data']['tokenStatus'] ? 'اتصال و کلید درست است.' : 'کلید را در config.php تنظیم کنید.';
```

<div dir="rtl">

- **اتصال:** اگر `success` برابر `true` بود، ارتباط با سرور برقرار است.
- **کلید:** درستی کلید فقط از `data.tokenStatus` معلوم می‌شود، چون `Echo` با کلید نامعتبر هم پاسخ موفق می‌دهد.

---

## ۹. مدیریت خطا

فقط `success` را بررسی کنید. دلیل ناموفق بودن در `message` و معادل عددی آن در `code` است. از مقدار `code` نمی‌توان فهمید که درخواست به سرور رسیده است یا نه.

| نشانه | علت احتمالی | راه‌حل |
|---|---|---|
| کد `401` | کلید تنظیم نشده، نامعتبر یا محدود به IP دیگر است | کلید را از `https://p.api.ir` دوباره کپی و محدودیت IP آن را بررسی کنید |
| پیام خطای اتصال یا DNS | مسیر خروجی سرور شما به `s.api.ir` بسته است | فایروال یا پروکسی سرور را بررسی کنید |
| پیام خطای گواهی SSL | گواهی‌های سرور شما قدیمی است | به‌روزرسانی گواهی‌های ریشه‌ی سرور |
| پایان زمان انتظار | پاسخ در زمان تعیین‌شده نرسیده است | مقدار Timeout همان فراخوانی را بیشتر کنید |
| پیام <code dir="ltr">Call to undefined function curl_init()</code> | افزونه‌ی `curl` در PHP فعال نیست | افزونه‌ی `curl` را فعال کنید |

> پس از پاسخ ناموفق، درخواست را خودکار تکرار نکنید؛ هر فراخوانی ممکن است از اعتبار حساب کم کند. پیام را به کاربر نشان دهید و منتظر تصمیم او بمانید.

---

## ۱۰. نکات امنیتی و عملیاتی

- **نگه‌داری کلید:** فایل `config.php` دارای کلید واقعی را در گیت عمومی قرار ندهید.
- **سمت سرور:** کلید را در JavaScript یا برنامه‌ی موبایل قرار ندهید.
- **نمایش پیام در HTML:** متن `message` و داده‌های پاسخ را پیش از نمایش از `htmlspecialchars` عبور دهید.
- **ورودی کاربر:** پیش از ارسال، قالب کد ملی، موبایل، شبا و کد پستی را بررسی کنید.
- **ارسال دوباره‌ی فرم:** پس از کلیک، دکمه را غیرفعال کنید تا یک کاربر چند درخواست هم‌زمان نفرستد.
- **محدودیت IP:** برای کلیدهای سرور، محدودیت IP را در پنل فعال کنید.
- **مالکیت کلید:** پس از تحویل پروژه، کلید خود را حذف کنید تا مالک پروژه کلید خودش را بسازد.

---

## ۱۱. پشتیبانی و منابع

- وب‌سایت `https://api.ir`
- پنل کاربری `https://p.api.ir`
- نمونه‌کد زبان‌ها `https://s.api.ir/code`
- نسخه‌ی به‌روز OpenAPI در `https://s.api.ir/json`
- مستندات Postman در `https://documenter.getpostman.com/view/40733477/2sAYJ7gJsi`
- وضعیت سرویس‌ها `https://status.api.ir/status/api-ir`
- ایمیل `info@api.ir`
- تلفن `90002244`
- مخزن `https://github.com/api-ir/php-sdk`

</div>
