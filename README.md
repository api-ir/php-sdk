# API.IR PHP SDK

SDK رسمی PHP پلتفرم **api.ir** — ساده، خوانا و بدون هیچ وابستگی بیرونی. فقط PHP و افزونه‌ی `curl`.

**فهرست مطالب**

1. [معرفی api.ir](#۱-معرفی-apiir)
2. [ثبت‌نام و دریافت کلید](#۲-ثبتنام-و-دریافت-کلید)
3. [شروع سریع](#۳-شروع-سریع)
4. [قرارداد خروجی](#۴-قرارداد-خروجی)
5. [فهرست کامل وب‌سرویس‌ها](#۵-فهرست-کامل-وبسرویسها)
6. [راهنمای هر سرویس](#۶-راهنمای-هر-سرویس)
7. [سناریوهای پرکاربرد](#۷-سناریوهای-پرکاربرد)
8. [تست بدون هزینه](#۸-تست-بدون-هزینه)
9. [مدیریت خطا](#۹-مدیریت-خطا)
10. [نکات امنیتی](#۱۰-نکات-امنیتی)
11. [پشتیبانی و منابع](#۱۱-پشتیبانی-و-منابع)

---

## ۱. معرفی api.ir

**api.ir** یک **پلتفرم جامع ارائه وب‌سرویس** است که احراز هویت، استعلام‌های هویتی و بانکی، OTP پیامکی و صوتی و پیامک را با **استاندارد واحد** و **پایداری بالا** از طریق **یک کلید یکپارچه** در اختیار شما می‌گذارد.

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

1. **ثبت‌نام**: حساب کاربری خود را در `https://p.api.ir` بسازید — رایگان و **بدون هزینه‌ی اولیه**.
2. **ساخت کلید**: وارد پنل `https://p.api.ir` شوید و یک کلید API بسازید. هر حساب **۵ کلید رایگان** و اتصال **۵ نرم‌افزار یا پلتفرم** دارد؛ کلید **آنی و لحظه‌ای** فعال می‌شود و **مدیریت IP و محدودیت برای هر کلید** از همان پنل انجام می‌شود.
3. **قرار دادن کلید در SDK**: کلید را کپی کنید و در `APIIR_TOKEN` داخل `config.php` قرار دهید، سپس به بخش ۳ «شروع سریع» بروید. اعتبار حساب و **لاگ همه‌ی فراخوانی‌ها** نیز در همان پنل دیده می‌شود (**پرداخت به‌ازای مصرف**).

> برای هر نرم‌افزار یک کلید مجزا بسازید و پس از تحویل پروژه کلید را حذف کنید.

---

## ۳. شروع سریع

**پیش‌نیاز:** PHP 7.4 یا بالاتر و افزونه‌ی `curl`.

1. در `https://p.api.ir` ثبت‌نام کنید و یک کلید بسازید (بخش ۲).
2. پوشه‌ی `apiir/` را کنار اسکریپت خود کپی کنید و کلید را در `apiir/config.php` قرار دهید:

   ```php
   define('APIIR_TOKEN', 'YOUR_API_TOKEN');   // کلید شما
   define('APIIR_TIMEOUT', 30);               // مهلت سراسری سرویس‌های سبک (ثانیه)
   define('APIIR_SSL_VERIFY', true);          // اعتبارسنجی SSL — همیشه true بماند
   ```

   این سه ثابت کنار هم تنها تنظیمات SDK هستند. آدرس سرویس (`https://s.api.ir`) بخشی از سرویس است و قابل تنظیم نیست.
3. نمونه کد زیر را اجرا کنید.

### نمونه کد شروع سریع

```php
require_once __DIR__ . '/apiir/services/shahkar.php';

$result = apiir_shahkar('0010007700', '09120000000', false);

if (!$result['success']) {
    echo $result['message'];
    exit;
}

echo $result['data'] === true ? 'تطابق دارد' : 'تطابق ندارد';
```

همه‌ی نمونه‌های این سند فرض می‌کنند اسکریپت شما کنار پوشه‌ی `apiir/` قرار دارد؛ در غیر این صورت فقط مسیر `require_once` را تغییر دهید.

### احراز هویت

احراز هویت با استاندارد **Bearer Token** انجام می‌شود. کلید از پنل کاربری `https://p.api.ir` ساخته می‌شود (۵ کلید رایگان برای هر حساب). شما فقط `APIIR_TOKEN` را در `config.php` مقدار می‌دهید و SDK آن را به‌صورت خودکار در هدر `Authorization: Bearer {token}` همه‌ی درخواست‌ها قرار می‌دهد. هیچ تابع سرویسی پارامتر توکن ندارد. کلید نامعتبر یا تنظیم‌نشده با `success = false` و `code = 401` برمی‌گردد (بخش ۹). محدودیت IP برای هر کلید از همان پنل قابل تنظیم است.

### مهلت پاسخ (timeout)

`APIIR_TIMEOUT` (ثانیه) در `config.php` مهلت سراسری سرویس‌های سبک است. هر سرویس پیش‌فرض مخصوص خودش را در امضای تابع دارد (سرویس‌های حجیم مانند احراز ویدئویی یا ارسال گروهی مهلت بیشتری دارند) و در هر فراخوانی با آخرین آرگومان `$timeout` قابل تغییر است:

```php
$result = apiir_shahkar('0010007700', '09120000000', false, 10); // مهلت ۱۰ ثانیه فقط برای همین فراخوانی
```

وقتی مهلت تمام شود، خروجی همان آرایه‌ی استاندارد با `success = false` و متن خطا در `message` است و هیچ استثنایی پرتاب نمی‌شود.

### اعتبارسنجی SSL

`APIIR_SSL_VERIFY` در `config.php` پیش‌فرض `true` است و گواهی سرور `s.api.ir` را بررسی می‌کند. این تنظیم سراسری است، برای همه‌ی توابع یکسان اعمال می‌شود و به‌ازای هر فراخوانی قابل تغییر نیست. فقط اگر سرور شما خطای گواهی می‌دهد و **فقط به‌صورت موقت** آن را `false` کنید؛ راه‌حل درست به‌روزرسانی گواهی‌های ریشه‌ی سرور است.

> **هشدار:** خاموش کردن اعتبارسنجی SSL امنیت ارتباط را از بین می‌برد و کلید شما را در معرض شنود قرار می‌دهد.

---

## ۴. قرارداد خروجی

هر تابع سرویس **همیشه** یک آرایه با همین چهار کلید برمی‌گرداند:

| کلید | نوع | معنی |
|---|---|---|
| `success` | `bool` | فقط وقتی `true` است که سرویس هم `true` برگردانده باشد |
| `code` | `int` | فیلد `code` سرویس؛ در خطای شبکه یا پاسخ نامعتبر `0` |
| `message` | `string\|null` | پیام سرویس؛ در حالت خطا هرگز خالی نیست |
| `data` | `mixed\|null` | فیلد `data` سرویس؛ نوع آن در راهنمای هر سرویس آمده است |

> **همیشه اول `success` را بررسی کنید، سپس در صورت `null` نبودن `data`، مقدار آن را بخوانید.**

الگوی استاندارد مدیریت خطا:

```php
$result = apiir_shahkar('0010007700', '09120000000', false);
if (!$result['success']) {
    echo $result['message'];          // دلیل خطا، همیشه پر است
    exit;
}
$data = $result['data'];              // فقط بعد از success
```

در هر شرایطی — خطای شبکه، تمام شدن مهلت، پاسخ غیر ۲۰۰، پاسخ غیرقابل تبدیل — همین آرایه برمی‌گردد و هیچ استثنایی پرتاب نمی‌شود. اگر خطایی رخ داده باشد، متن آن در `message` است. کد HTTP در خروجی وجود ندارد.

---

## ۵. فهرست کامل وب‌سرویس‌ها

همه‌ی وب‌سرویس‌ها به ترتیب OpenAPI رسمی (`https://s.api.ir/json`):

| سرویس | نام فارسی | شرح مختصر | پیاده‌سازی |
|---|---|---|---|
| `Echo` | Echo | تست رایگان اتصال، کلید و ساختار پاسخ بدون کسر اعتبار | [echo.php](services/echo.php) |
| `Shahkar` | احراز هویت شاهکار | تطبیق کد ملی یا شناسه ملی با شماره موبایل (رمزشده، حقیقی و حقوقی) | [shahkar.php](services/shahkar.php) |
| `ShahkarLite` | احراز هویت شاهکار Lite | نسخه‌ی سبک و ارزان‌تر شاهکار برای تطبیق کد ملی با موبایل | [shahkar-lite.php](services/shahkar-lite.php) |
| `ShahkarPro` | احراز هویت شاهکار Pro | نسخه‌ی پرو شاهکار با پایداری بالاتر برای سازمان‌ها | [shahkar-pro.php](services/shahkar-pro.php) |
| `PersonInfo` | استعلام مشخصات هویتی | مشخصات هویتی و وضعیت حیات از ثبت احوال با کد ملی و تاریخ تولد | [person-info.php](services/person-info.php) |
| `PersonData` | استعلام مشخصات هویتی 2 | مشخصات هویتی به‌همراه تصویر کارت ملی (Base64) از ثبت احوال | [person-data.php](services/person-data.php) |
| `CardMatch` | تطبیق کد ملی با کارت بانکی | تطبیق کد ملی و تاریخ تولد با شماره کارت بانکی | [card-match.php](services/card-match.php) |
| `CardMobileMatch` | تطبیق کارت بانکی با موبایل | تطبیق شماره موبایل با شماره کارت بانکی | [card-mobile-match.php](services/card-mobile-match.php) |
| `IbanMatch` | تطبیق کد ملی با شبا | تطبیق کد ملی و تاریخ تولد با شماره شبا | [iban-match.php](services/iban-match.php) |
| `IbanMatchPro` | تطبیق کد ملی با شبا پرو (سیاح) | تطبیق کد ملی با شبا بدون تاریخ تولد (سیاح) | [iban-match-pro.php](services/iban-match-pro.php) |
| `Call` | وب سرویس تماس تلفنی | برقراری تماس تلفنی با پیام صوتی به لیستی از شماره‌ها | [call.php](services/call.php) |
| `CallOTP` | وب سرویس OTP تلفنی | اعلام کد یک‌بارمصرف از طریق تماس تلفنی | [call-otp.php](services/call-otp.php) |
| `CallOTPalt` | وب سرویس OTP تلفنی alt | نسخه‌ی پشتیبان OTP تلفنی با شبکه‌ی مجزا | [call-otp-alt.php](services/call-otp-alt.php) |
| `SmsOTP` | وب سرویس OTP پیامکی | ارسال کد یک‌بارمصرف پیامکی با خط ۸ رقمی به همه‌ی شماره‌ها | [sms-otp.php](services/sms-otp.php) |
| `SendSms` | ارسال پیامک خدماتی | ارسال پیامک خدماتی با خط اختصاصی به لیستی از شماره‌ها | [send-sms.php](services/send-sms.php) |
| `VideoVerifySpeechText` | دریافت متن تصادفی ورودی احراز ویدئویی | تولید متن تصادفی برای خواندن در احراز ویدئویی | [video-verify-speech-text.php](services/video-verify-speech-text.php) |
| `VideoVerify` | احراز ویدئویی بایومتریک | احراز هویت بایومتریک ویدئویی با زنده‌سنجی و تطبیق گفتار | [video-verify.php](services/video-verify.php) |
| `Enamad` | استعلام دارنده اینماد | استعلام وضعیت نماد اعتماد الکترونیکی یک دامنه | [enamad.php](services/enamad.php) |
| `IsHoliday` | استعلام تعطیلی امروز | تعیین تعطیل بودن امروز با احتساب اختیاری آخر هفته | [is-holiday.php](services/is-holiday.php) |
| `Wallpaper` | وب سرویس بگراند پویا برنامه | دریافت تصویر پس‌زمینه‌ی روزانه از سراسر جهان | [wallpaper.php](services/wallpaper.php) |
| `IPLocation` | وب سرویس تشخیص موقعیت IP | دریافت موقعیت جغرافیایی یک آدرس IPv4 | [ip-location.php](services/ip-location.php) |
| `CheckEmail` | اعتبار سنجی ایمیل | بررسی صحت آدرس و فعال بودن ایمیل | [check-email.php](services/check-email.php) |
| `IPIsIran` | وب سرویس تشخیص IP ایرانی | تشخیص ایرانی بودن یک آدرس IPv4 | [ip-is-iran.php](services/ip-is-iran.php) |
| `MyIP` | وب سرویس دریافت IP برنامه (کلاینت) | دریافت IP عمومی برنامه برای تنظیم محدودیت IP کلید | [my-ip.php](services/my-ip.php) |
| `BankAccountInfo` | استعلام شبا با شماره حساب | دریافت شبا، وضعیت و مالکان از شماره حساب بانکی | [bank-account-info.php](services/bank-account-info.php) |
| `BankCardInfo` | استعلام مشخصات کارت بانکی | دریافت نام دارنده، شبا و شماره حساب از شماره کارت | [bank-card-info.php](services/bank-card-info.php) |
| `CardInfo` | استعلام نام مالک کارت بانکی | دریافت نام مالک کارت بانکی | [card-info.php](services/card-info.php) |
| `CardToIban` | سرویس تبدیل کارت به شبا | تبدیل شماره کارت به شبا با نام دارنده و بانک | [card-to-iban.php](services/card-to-iban.php) |
| `IbanInfo` | استعلام نام دارنده شبا | دریافت نام دارنده، بانک و وضعیت فعال بودن شبا | [iban-info.php](services/iban-info.php) |
| `CompanyInfo` | استعلام شخص حقوقی | اطلاعات ثبتی شخص حقوقی با شناسه ملی | [company-info.php](services/company-info.php) |
| `CompanyMembers` | استعلام اعضای هیئت مدیره | فهرست اعضای هیئت مدیره و سهامداران شرکت | [company-members.php](services/company-members.php) |
| `CompanyNewspapers` | استعلام اگهی های روزنامه رسمی | فهرست آگهی‌های روزنامه رسمی شرکت | [company-newspapers.php](services/company-newspapers.php) |
| `CompanySignatories` | استعلام صاحبین حق امضا شرکت‌ها | صاحبان حق امضای شرکت طبق روزنامه رسمی | [company-signatories.php](services/company-signatories.php) |
| `TaxRecords` | استعلام پرونده ها مالیاتی | پرونده‌های مالیاتی و وضعیت ثبت‌نام اشخاص حقیقی و حقوقی | [tax-records.php](services/tax-records.php) |
| `GeoToAddress` | تبدیل لوکیشن به آدرس | تبدیل مختصات جغرافیایی به استان، شهر و آدرس | [geo-to-address.php](services/geo-to-address.php) |
| `PostalCodeInfo` | سرویس استعلام کدپستی | دریافت آدرس دقیق از کد پستی | [postal-code-info.php](services/postal-code-info.php) |
| `PostalCodePro` | سرویس استعلام کدپستی نسخه Pro | دریافت آدرس دقیق و مختصات از کد پستی | [postal-code-pro.php](services/postal-code-pro.php) |
| `PostalTracking` | سرویس رهیگیری بسته پستی | رهگیری مرسوله‌ی پستی با کد رهگیری | [postal-tracking.php](services/postal-tracking.php) |
| `PostalCodeLocation` | سرویس دریافت لوکیشن با کدپستی | دریافت مختصات و لینک نقشه از کد پستی | [postal-code-location.php](services/postal-code-location.php) |
| `ChatGPT` | وب سرویس Chat GPT | پردازش متن با مدل GPT نسخه ۴ | [chat-gpt.php](services/chat-gpt.php) |
| `TextToSpeech` | تبدیل متن به صوت با هوش مصنوعی بومی | تبدیل متن کوتاه به صوت با هوش مصنوعی بومی | [text-to-speech.php](services/text-to-speech.php) |
| `Sana` | استعلام سامانه ثنا | استعلام ثبت‌نام در سامانه ثنا با کد یا شناسه ملی | [sana.php](services/sana.php) |
| `UnpaidCheque` | استعلام تعداد چک برگشتی | تعداد و مبلغ چک‌های برگشتی با کد ملی | [unpaid-cheque.php](services/unpaid-cheque.php) |
| `UnpaidChequeLite` | استعلام تعداد چک برگشتی Lite | فقط تعداد چک‌های برگشتی با کد ملی | [unpaid-cheque-lite.php](services/unpaid-cheque-lite.php) |
| `UnpaidChequePro` | استعلام تعداد چک برگشتی پرو | تعداد، مبلغ و فهرست چک‌های برگشتی با شعبه | [unpaid-cheque-pro.php](services/unpaid-cheque-pro.php) |
| `ChequeColor` | استعلام رنگ چک صیادی | رنگ اعتباری چک صیادی صادرکننده | [cheque-color.php](services/cheque-color.php) |
| `ChequeInfo` | استعلام مشخصات چک صیادی | مشخصات چک صیادی با شناسه‌ی چک | [cheque-info.php](services/cheque-info.php) |
| `License` | استعلام اعتبار مجوز شغلی | اعتبار مجوز شغلی (پروانه کسب) با کد پیگیری | [license.php](services/license.php) |
| `MedicalLicense` | استعلام اعتبار پروانه پزشکی | اعتبار پروانه‌ی پزشکی با کد نظام پزشکی | [medical-license.php](services/medical-license.php) |
| `ActiveLoans` | استعلام تسهیلات فعال بانکی | تسهیلات فعال بانکی، مانده و معوقات با کد ملی | [active-loans.php](services/active-loans.php) |
| `PassportStatus` | استعلام وضعیت پاسپورت | وضعیت درخواست و اعتبار گذرنامه با کد ملی و موبایل | [passport-status.php](services/passport-status.php) |
| `DrivingScore` | استعلام نمره منفی گواهینامه | نمره‌ی منفی و تعداد خلافی گواهینامه | [driving-score.php](services/driving-score.php) |
| `DrivingLisense` | استعلام گواهینامه رانندگی قدیم | استعلام گواهینامه‌های رانندگی (نسخه‌ی قدیم) | [driving-lisense.php](services/driving-lisense.php) |
| `DrivingLicense` | استعلام گواهینامه رانندگی جدید | استعلام گواهینامه‌های رانندگی (نسخه‌ی جدید) | [driving-license.php](services/driving-license.php) |
| `MilitaryStatus` | استعلام خدمت سربازی | وضعیت نظام وظیفه با کد ملی و تاریخ تولد | [military-status.php](services/military-status.php) |
| `ActivePlates` | استعلام پلاک های فعال | فهرست پلاک‌های فعال یک فرد با کد ملی و موبایل | [active-plates.php](services/active-plates.php) |
| `PlateHistory` | استعلام تاریخچه پلاک | تاریخچه‌ی نصب و فک پلاک با کد ملی و شماره پلاک | [plate-history.php](services/plate-history.php) |
| `VehicleCard` | استعلام کارت و سند خودرو | وضعیت کارت و سند خودرو با کد ملی و پلاک | [vehicle-card.php](services/vehicle-card.php) |
| `VehicleInfo` | استعلام مشخصات و مدل خودرو | شماره موتور، شاسی، VIN و مدل خودرو با کد ملی و پلاک | [vehicle-info.php](services/vehicle-info.php) |
| `VehicleViolation` | وب سرویس استعلام خلافی خودرو | فهرست و مبلغ خلافی‌های خودرو | [vehicle-violation.php](services/vehicle-violation.php) |
| `NationalityStatus` | استعلام وضعیت اتباع | اعتبار کارت اتباع با کد و نوع کد | [nationality-status.php](services/nationality-status.php) |
| `WatterBill` | وب سرویس قبض آب | مبلغ و شناسه پرداخت قبض آب با شناسه قبض | [watter-bill.php](services/watter-bill.php) |
| `WatterBillInfo` | وب سرویس قبض آب با جزئیات | قبض آب به‌همراه مشخصات مشترک | [watter-bill-info.php](services/watter-bill-info.php) |
| `GasBill` | وب سرویس قبض گاز | مبلغ و شناسه پرداخت قبض گاز | [gas-bill.php](services/gas-bill.php) |
| `GasBillInfo` | وب سرویس قبض گاز با جزئیات | قبض گاز به‌همراه مشخصات اشتراک | [gas-bill-info.php](services/gas-bill-info.php) |
| `PowerBill` | وب سرویس قبض برق | مبلغ و شناسه پرداخت قبض برق | [power-bill.php](services/power-bill.php) |
| `PowerBillInfo` | وب سرویس قبض برق با جزئیات | قبض برق به‌همراه مشخصات مشترک | [power-bill-info.php](services/power-bill-info.php) |

---

## ۶. راهنمای هر سرویس

در همه‌ی سرویس‌ها آخرین آرگومان اختیاری `$timeout` است که در جدول پارامترها نیامده؛ توضیح آن در بخش ۳ «مهلت پاسخ (timeout)» است. نمونه‌مقدارها همان مقادیر نمونه‌ی OpenAPI هستند.

### ۶.۱ Echo — Echo

**کاربرد:** تست رایگان اتصال، کلید و ساختار پاسخ بدون کسر اعتبار.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `name` | رشته | بله | نام شما؟ | `"علی"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/echo.php';

$result = apiir_echo('علی');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** بدون هزینه و بدون کسر اعتبار؛ برای بررسی کلید و مسیر شبکه قبل از پیاده‌سازی عملیاتی.

### ۶.۲ Shahkar — احراز هویت شاهکار

**کاربرد:** تطبیق کد ملی یا شناسه ملی با شماره موبایل (رمزشده، حقیقی و حقوقی).

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی یا شناسه ملی | `"0010007700"` |
| `mobile` | رشته | بله | موبایل با فرمت 09120001111 | `"09120000000"` |
| `isCompany` | بولین | بله | حقوقی یا حقیقی | `false` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/shahkar.php';

$result = apiir_shahkar('0010007700', '09120000000', false);

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
true
```

**نکته:** کد ملی ۱۰ رقمی با صفر ابتدایی؛ موبایل با فرمت 09120001111؛ برای اشخاص حقوقی `isCompany` را `true` بدهید.

### ۶.۳ ShahkarLite — احراز هویت شاهکار Lite

**کاربرد:** نسخه‌ی سبک و ارزان‌تر شاهکار برای تطبیق کد ملی با موبایل.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `"0010007700"` |
| `mobile` | رشته | بله | موبایل با فرمت 09120001111 | `"09120000000"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/shahkar-lite.php';

$result = apiir_shahkar_lite('0010007700', '09120000000');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
true
```

**نکته:** مناسب کسب‌وکارهای کوچک؛ دیتا رمزشده ارسال نمی‌شود.

### ۶.۴ ShahkarPro — احراز هویت شاهکار Pro

**کاربرد:** نسخه‌ی پرو شاهکار با پایداری بالاتر برای سازمان‌ها.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی یا شناسه ملی | `"0010007700"` |
| `mobile` | رشته | بله | موبایل با فرمت 09120001111 | `"09120000000"` |
| `isCompany` | بولین | بله | حقوقی یا حقیقی | `false` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/shahkar-pro.php';

$result = apiir_shahkar_pro('0010007700', '09120000000', false);

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
true
```

**نکته:** کد ملی ۱۰ رقمی یا شناسه ملی؛ برای اشخاص حقوقی `isCompany` را `true` بدهید.

### ۶.۵ PersonInfo — استعلام مشخصات هویتی

**کاربرد:** مشخصات هویتی و وضعیت حیات از ثبت احوال با کد ملی و تاریخ تولد.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `"0010007700"` |
| `birthDate` | رشته | بله | تاریخ تولد به فرمت : 1370/1/1 | `"1371/1/1"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/person-info.php';

$result = apiir_person_info('0010007700', '1371/1/1');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** تاریخ تولد شمسی به فرمت `1370/1/1`؛ نیاز به سطح مجوز trust level.

### ۶.۶ PersonData — استعلام مشخصات هویتی 2

**کاربرد:** مشخصات هویتی به‌همراه تصویر کارت ملی (Base64) از ثبت احوال.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `"0010007700"` |
| `birthDate` | رشته | بله | تاریخ تولد به فرمت : 1370/1/1 | `"1371/1/1"` |

**مهلت پیش‌فرض:** ۶۰ ثانیه — پاسخ حاوی تصویر کارت ملی به‌صورت Base64 است.

```php
require_once __DIR__ . '/apiir/services/person-data.php';

$result = apiir_person_data('0010007700', '1371/1/1');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** ارائه فقط به سازمان‌ها و شرکت‌ها با مجوز؛ تاریخ تولد به فرمت `1370/1/1`؛ فیلد `imageBase64` در صورت وجود پر می‌شود.

### ۶.۷ CardMatch — تطبیق کد ملی با کارت بانکی

**کاربرد:** تطبیق کد ملی و تاریخ تولد با شماره کارت بانکی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `"0010007700"` |
| `birthDate` | رشته | بله | تاریخ تولد به فرمت : 1370/1/1 | `"1371/1/1"` |
| `cardNumber` | رشته | بله | شماره کارت بانکی | `"6037990000000000"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/card-match.php';

$result = apiir_card_match('0010007700', '1371/1/1', '6037990000000000');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
true
```

**نکته:** شماره کارت ۱۶ رقمی بدون فاصله؛ تاریخ تولد به فرمت `1370/1/1`.

### ۶.۸ CardMobileMatch — تطبیق کارت بانکی با موبایل

**کاربرد:** تطبیق شماره موبایل با شماره کارت بانکی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `mobile` | رشته | بله | موبایل با فرمت 09120001111 | `"09120000000"` |
| `cardNumber` | رشته | بله | شماره کارت بانکی | `"6037990000000000"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/card-mobile-match.php';

$result = apiir_card_mobile_match('09120000000', '6037990000000000');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
true
```

**نکته:** شماره کارت ۱۶ رقمی بدون فاصله؛ موبایل با فرمت 09120001111.

### ۶.۹ IbanMatch — تطبیق کد ملی با شبا

**کاربرد:** تطبیق کد ملی و تاریخ تولد با شماره شبا.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `"0010007700"` |
| `birthDate` | رشته | بله | تاریخ تولد به فرمت : 1370/1/1 | `"1371/1/1"` |
| `iban` | رشته | بله | شماره شبا 26 رقمی به فرمت IR000000000000000000000000 | `"IR820540102680020817909002"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/iban-match.php';

$result = apiir_iban_match('0010007700', '1371/1/1', 'IR820540102680020817909002');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
true
```

**نکته:** شبا ۲۶ رقمی با پیشوند `IR`؛ تاریخ تولد به فرمت `1370/1/1`.

### ۶.۱۰ IbanMatchPro — تطبیق کد ملی با شبا پرو (سیاح)

**کاربرد:** تطبیق کد ملی با شبا بدون تاریخ تولد (سیاح).

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `"0010007700"` |
| `iban` | رشته | بله | شماره شبا 26 رقمی به فرمت IR000000000000000000000000 | `"IR820540102680020817909002"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/iban-match-pro.php';

$result = apiir_iban_match_pro('0010007700', 'IR820540102680020817909002');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
true
```

**نکته:** شبا ۲۶ رقمی با پیشوند `IR`.

### ۶.۱۱ Call — وب سرویس تماس تلفنی

**کاربرد:** برقراری تماس تلفنی با پیام صوتی به لیستی از شماره‌ها.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `voiceID` | رشته | بله | شناسه فایل صوتی | `"397FB7F7-38A5-4748-A72B-352FF36B0D71"` |
| `numbers` | آرایه | بله | لیستی از شماره موبایل ها یا تلفن های ثابت | `["09120000000", "02112345678"]` |

**مهلت پیش‌فرض:** ۶۰ ثانیه — ارسال گروهی به لیستی از شماره‌ها.

```php
require_once __DIR__ . '/apiir/services/call.php';

$result = apiir_call('397FB7F7-38A5-4748-A72B-352FF36B0D71', ['09120000000', '02112345678']);

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
true
```

**نکته:** `voiceID` شناسه‌ی فایل صوتی است؛ `numbers` لیستی از شماره موبایل یا تلفن ثابت.

### ۶.۱۲ CallOTP — وب سرویس OTP تلفنی

**کاربرد:** اعلام کد یک‌بارمصرف از طریق تماس تلفنی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `code` | رشته | بله | کد یکبار مصرف یا OTP | `"12345"` |
| `number` | رشته | بله | شماره موبایل 09121112222 یا تلفن ثابت به فرمت 02122228888 | `"09121112222"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/call-otp.php';

$result = apiir_call_otp('12345', '09121112222');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
true
```

**نکته:** شماره موبایل به فرمت 09121112222 یا تلفن ثابت به فرمت 02122228888؛ کد را سمت برنامه تولید و با انقضا ذخیره کنید (بخش ۷).

### ۶.۱۳ CallOTPalt — وب سرویس OTP تلفنی alt

**کاربرد:** نسخه‌ی پشتیبان OTP تلفنی با شبکه‌ی مجزا.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `code` | رشته | بله | کد یکبار مصرف یا OTP | `"1234"` |
| `number` | رشته | بله | شماره موبایل 09121112222 یا تلفن ثابت به فرمت 02122228888 | `"09121112222"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/call-otp-alt.php';

$result = apiir_call_otp_alt('1234', '09121112222');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
true
```

**نکته:** شماره موبایل به فرمت 09121112222 یا تلفن ثابت به فرمت 02122228888.

### ۶.۱۴ SmsOTP — وب سرویس OTP پیامکی

**کاربرد:** ارسال کد یک‌بارمصرف پیامکی با خط ۸ رقمی به همه‌ی شماره‌ها.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `code` | رشته | بله | کد یا OTP | `"123456"` |
| `mobile` | رشته | بله | موبایل به فرمت 09121112222 | `"09120000000"` |
| `template` | عدد صحیح | خیر (پیش‌فرض: `1`) | کد=0 کد ورود=1 کد تایید=2 رمز=3 رمز ورود=4 و برای افزودن نام به انتها پیامک به پشتیبانی پیام دهید | `1` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/sms-otp.php';

$result = apiir_sms_otp('123456', '09120000000');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
true
```

**نکته:** `template`: کد=0، کد ورود=1، کد تایید=2، رمز=3، رمز ورود=4. کد را سمت برنامه تولید و با انقضا ذخیره کنید (بخش ۷).

### ۶.۱۵ SendSms — ارسال پیامک خدماتی

**کاربرد:** ارسال پیامک خدماتی با خط اختصاصی به لیستی از شماره‌ها.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `message` | رشته | بله | متن پیامک | `"کاربر گرامی بسته شما با شماره 1828772 به پست ارسال شد"` |
| `mobiles` | آرایه | بله | موبابل ها به صورت لیست | `["09120001111", "09120002222"]` |

**مهلت پیش‌فرض:** ۶۰ ثانیه — ارسال گروهی به لیستی از شماره‌ها.

```php
require_once __DIR__ . '/apiir/services/send-sms.php';

$result = apiir_send_sms('کاربر گرامی بسته شما با شماره 1828772 به پست ارسال شد', ['09120001111', '09120002222']);

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
1
```

**نکته:** `mobiles` لیستی از رشته‌هاست؛ متن فارسی بدون تغییر ارسال می‌شود.

### ۶.۱۶ VideoVerifySpeechText — دریافت متن تصادفی ورودی احراز ویدئویی

**کاربرد:** تولید متن تصادفی برای خواندن در احراز ویدئویی.

این سرویس پارامتر ورودی ندارد و بدنه‌ی `{}` ارسال می‌شود.

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/video-verify-speech-text.php';

$result = apiir_video_verify_speech_text();

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
"بهار فصل شگوفه هاست"
```

**نکته:** خروجی این سرویس را در پارامتر `speechText` سرویس `VideoVerify` استفاده کنید.

### ۶.۱۷ VideoVerify — احراز ویدئویی بایومتریک

**کاربرد:** احراز هویت بایومتریک ویدئویی با زنده‌سنجی و تطبیق گفتار.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `"0010007700"` |
| `birthDate` | رشته | بله | تاریخ تولد به فرمت : 1370/1/1 | `"1371/1/1"` |
| `serialNumber` | رشته | بله | سریال پشت کارت ملی یا رهیگیری رسید کارت ملی | `"i1R8389398"` |
| `videoBase64` | رشته | بله | ویدئوی سلفی کاربر به صورت بیس64 و حداکثر 5مگابایت | `"iVBORw0KGgoAAAANSUhEUgAA..."` |
| `speechText` | رشته | بله | متنی تصادفی که فرد در زمان ضبط می خواند و از متد VideoSpeechText دریافت کنید | `"بهار فصل شگوفه هاست"` |
| `matchingThreshold` | عدد صحیح | خیر (پیش‌فرض: `80`) | حد آستانه تطبیق چهره | `80` |
| `livenessThreshold` | عدد صحیح | خیر (پیش‌فرض: `80`) | حد آستانه زنده سنجی | `80` |
| `speechThreshold` | عدد صحیح | خیر (پیش‌فرض: `50`) | حد آستانه تطبیق گفتار | `50` |

**مهلت پیش‌فرض:** ۱۲۰ ثانیه — ارسال ویدئوی Base64 تا ۵ مگابایت و پردازش بایومتریک زمان‌بر.

```php
require_once __DIR__ . '/apiir/services/video-verify.php';

$video = base64_encode(file_get_contents('selfie.mp4'));

$result = apiir_video_verify('0010007700', '1371/1/1', 'i1R8389398', $video, 'بهار فصل شگوفه هاست');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** ویدئوی سلفی حداکثر ۵ مگابایت به‌صورت Base64؛ `speechText` حداقل ۱۰ کاراکتر و از سرویس `VideoVerifySpeechText`؛ `serialNumber` حداقل ۵ کاراکتر.

### ۶.۱۸ Enamad — استعلام دارنده اینماد

**کاربرد:** استعلام وضعیت نماد اعتماد الکترونیکی یک دامنه.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `domain` | رشته | بله | نام دامنه | `"mci.ir"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/enamad.php';

$result = apiir_enamad('mci.ir');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** نام دامنه بدون `http://` و بدون `www`، مانند `mci.ir`.

### ۶.۱۹ IsHoliday — استعلام تعطیلی امروز

**کاربرد:** تعیین تعطیل بودن امروز با احتساب اختیاری آخر هفته.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `weekend` | بولین | خیر (پیش‌فرض: `true`) | تعطیلات آخر هفته هم لحاظ شود؟ | `true` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/is-holiday.php';

$result = apiir_is_holiday();

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
true
```

### ۶.۲۰ Wallpaper — وب سرویس بگراند پویا برنامه

**کاربرد:** دریافت تصویر پس‌زمینه‌ی روزانه از سراسر جهان.

این سرویس پارامتر ورودی ندارد و بدنه‌ی `{}` ارسال می‌شود.

**مهلت پیش‌فرض:** ۶۰ ثانیه — پاسخ حاوی تصویر است.

```php
require_once __DIR__ . '/apiir/services/wallpaper.php';

$result = apiir_wallpaper();

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
"..."
```

### ۶.۲۱ IPLocation — وب سرویس تشخیص موقعیت IP

**کاربرد:** دریافت موقعیت جغرافیایی یک آدرس IPv4.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `ip` | رشته | بله | آی پی ورژن 4 | `"5.212.154.19"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/ip-location.php';

$result = apiir_ip_location('5.212.154.19');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** فقط IPv4.

### ۶.۲۲ CheckEmail — اعتبار سنجی ایمیل

**کاربرد:** بررسی صحت آدرس و فعال بودن ایمیل.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `email` | رشته | بله | ایمیل | `"info@api.ir"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/check-email.php';

$result = apiir_check_email('info@api.ir');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
true
```

### ۶.۲۳ IPIsIran — وب سرویس تشخیص IP ایرانی

**کاربرد:** تشخیص ایرانی بودن یک آدرس IPv4.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `ip` | رشته | بله | آی پی ورژن 4 | `"192.168.1.1"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/ip-is-iran.php';

$result = apiir_ip_is_iran('192.168.1.1');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
true
```

**نکته:** فقط IPv4.

### ۶.۲۴ MyIP — وب سرویس دریافت IP برنامه (کلاینت)

**کاربرد:** دریافت IP عمومی برنامه برای تنظیم محدودیت IP کلید.

این سرویس پارامتر ورودی ندارد و بدنه‌ی `{}` ارسال می‌شود.

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/my-ip.php';

$result = apiir_my_ip();

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
"5.212.154.19"
```

**نکته:** برای تنظیم «محدودیت IP» کلید در پنل `https://p.api.ir` از همین مقدار استفاده کنید.

### ۶.۲۵ BankAccountInfo — استعلام شبا با شماره حساب

**کاربرد:** دریافت شبا، وضعیت و مالکان از شماره حساب بانکی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `accountNumber` | رشته | بله | شماره حساب بانکی | `"3022.100.18878774.1"` |
| `bankCode` | رشته | خیر (پیش‌فرض: `'012'`) | مرکزی=010 صنعت‌ومعدن=011 ملت=012 رفاه=013 مسکن=014 سپه=015 کشاورزی=016 ملی=017 تجارت=018 صادرات=019 توسعه‌صادرات=020 پست‌بانک=021 توسعه‌تعاون=022 کارآفرین=053 پارسیان=054 اقتصادنوین=055 سامان=056 پاسارگاد=057 سرمایه=058 سینا=059 مهرایران=060 شهر=061 آینده=062 گردشگری=064 دی=066 ایران‌زمین=069 رسالت=070 ملل=075 خاورمیانه=080 | `"012"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/bank-account-info.php';

$result = apiir_bank_account_info('3022.100.18878774.1');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "iban": "IR820540102680020817909002",
  "active": true,
  "owners": [
    "..."
  ]
}
```

**نکته:** `bankCode` در OpenAPI اختیاری با پیش‌فرض `012` (بانک ملت) است؛ برای حساب سایر بانک‌ها حتماً کد بانک را طبق فهرست توضیح پارامتر بدهید.

### ۶.۲۶ BankCardInfo — استعلام مشخصات کارت بانکی

**کاربرد:** دریافت نام دارنده، شبا و شماره حساب از شماره کارت.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `cardNumber` | رشته | بله | شماره کارت | `"6037990000000000"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/bank-card-info.php';

$result = apiir_bank_card_info('6037990000000000');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "name": "امیر تبریزی",
  "iban": "IR820540102680020817909002",
  "accountNumber": "122.344.1234567890.1"
}
```

**نکته:** شماره کارت ۱۶ رقمی بدون فاصله.

### ۶.۲۷ CardInfo — استعلام نام مالک کارت بانکی

**کاربرد:** دریافت نام مالک کارت بانکی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `cardNumber` | رشته | بله | شماره کارت بانکی | `"6037990000000000"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/card-info.php';

$result = apiir_card_info('6037990000000000');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "name": "بانک ملت"
}
```

**نکته:** شماره کارت ۱۶ رقمی بدون فاصله.

### ۶.۲۸ CardToIban — سرویس تبدیل کارت به شبا

**کاربرد:** تبدیل شماره کارت به شبا با نام دارنده و بانک.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `cardNumber` | رشته | بله | نمونه: 6037990000000000 | `"6037990000000000"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/card-to-iban.php';

$result = apiir_card_to_iban('6037990000000000');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "name": "علی رضایی",
  "iban": "IR820540102680020817909002",
  "bankName": "بانک ملت"
}
```

**نکته:** شماره کارت ۱۶ رقمی بدون فاصله.

### ۶.۲۹ IbanInfo — استعلام نام دارنده شبا

**کاربرد:** دریافت نام دارنده، بانک و وضعیت فعال بودن شبا.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `iban` | رشته | بله | شماره شبا 26 رقمی به فرمت IR000000000000000000000000 | `"IR820540102680020817909002"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/iban-info.php';

$result = apiir_iban_info('IR820540102680020817909002');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "name": "علی رضایی",
  "bankName": "بانک ملت",
  "active": true
}
```

**نکته:** شبا ۲۶ رقمی با پیشوند `IR`.

### ۶.۳۰ CompanyInfo — استعلام شخص حقوقی

**کاربرد:** اطلاعات ثبتی شخص حقوقی با شناسه ملی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalID` | رشته | بله | شناسه ملی شرکت | `"14007650912"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/company-info.php';

$result = apiir_company_info('14007650912');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "companyType": "شركت سهامي خاص",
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

**نکته:** شناسه ملی ۱۱ رقمی شرکت.

### ۶.۳۱ CompanyMembers — استعلام اعضای هیئت مدیره

**کاربرد:** فهرست اعضای هیئت مدیره و سهامداران شرکت.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalID` | رشته | بله | شناسه ملی شرکت | `"14007650912"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/company-members.php';

$result = apiir_company_members('14007650912');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** شناسه ملی ۱۱ رقمی شرکت.

### ۶.۳۲ CompanyNewspapers — استعلام اگهی های روزنامه رسمی

**کاربرد:** فهرست آگهی‌های روزنامه رسمی شرکت.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalID` | رشته | بله | شناسه ملی شرکت | `"14007650912"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/company-newspapers.php';

$result = apiir_company_newspapers('14007650912');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** `data` یک آرایه است و ممکن است خالی باشد؛ قبل از پیمایش `is_array` را بررسی کنید.

### ۶.۳۳ CompanySignatories — استعلام صاحبین حق امضا شرکت‌ها

**کاربرد:** صاحبان حق امضای شرکت طبق روزنامه رسمی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalID` | رشته | بله | شناسه ملی شرکت | `"14000567890"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/company-signatories.php';

$result = apiir_company_signatories('14000567890');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** شناسه ملی ۱۱ رقمی شرکت.

### ۶.۳۴ TaxRecords — استعلام پرونده ها مالیاتی

**کاربرد:** پرونده‌های مالیاتی و وضعیت ثبت‌نام اشخاص حقیقی و حقوقی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `inquiryCode` | رشته | بله | شماره ملی حقیقی/ شناسه ملی حقوقی/ شماره فراگیر/ شماره رهگیری/ شماره اقتصادی | `"14007650912"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/tax-records.php';

$result = apiir_tax_records('14007650912');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** `inquiryCode` می‌تواند شماره ملی حقیقی، شناسه ملی حقوقی، شماره فراگیر، شماره رهگیری یا شماره اقتصادی باشد.

### ۶.۳۵ GeoToAddress — تبدیل لوکیشن به آدرس

**کاربرد:** تبدیل مختصات جغرافیایی به استان، شهر و آدرس.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `latitude` | عدد اعشاری | بله | طول جغرافیایی | `35.6892` |
| `longitude` | عدد اعشاری | بله | عرض جغرافیایی | `51.389` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/geo-to-address.php';

$result = apiir_geo_to_address(35.6892, 51.389);

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "province": "تهران",
  "city": "تهران",
  "address": "تهران، خیابان انقلاب، پلاک 12"
}
```

**نکته:** مختصات را به‌صورت عدد اعشاری بدهید.

### ۶.۳۶ PostalCodeInfo — سرویس استعلام کدپستی

**کاربرد:** دریافت آدرس دقیق از کد پستی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `postalCode` | رشته | بله | کد پستی | `"1234567890"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/postal-code-info.php';

$result = apiir_postal_code_info('1234567890');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** کد پستی ۱۰ رقمی.

### ۶.۳۷ PostalCodePro — سرویس استعلام کدپستی نسخه Pro

**کاربرد:** دریافت آدرس دقیق و مختصات از کد پستی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `postalCode` | رشته | بله | کد پستی | `"1234567890"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/postal-code-pro.php';

$result = apiir_postal_code_pro('1234567890');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** کد پستی ۱۰ رقمی.

### ۶.۳۸ PostalTracking — سرویس رهیگیری بسته پستی

**کاربرد:** رهگیری مرسوله‌ی پستی با کد رهگیری.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `trackingCode` | رشته | بله | کد رهیگیری مرسوله | `"1234567890"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/postal-tracking.php';

$result = apiir_postal_tracking('1234567890');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** `details` آرایه‌ای از رویدادهای مسیر بسته است.

### ۶.۳۹ PostalCodeLocation — سرویس دریافت لوکیشن با کدپستی

**کاربرد:** دریافت مختصات و لینک نقشه از کد پستی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `postalCode` | رشته | بله | کد پستی | `"1234567890"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/postal-code-location.php';

$result = apiir_postal_code_location('1234567890');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "mapUrl": "https://maps.google.com/?q=34.6892,55.3890",
  "lat": 35.6892,
  "long": 51.389
}
```

**نکته:** کد پستی ۱۰ رقمی.

### ۶.۴۰ ChatGPT — وب سرویس Chat GPT

**کاربرد:** پردازش متن با مدل GPT نسخه ۴.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `command` | رشته | بله | نمونه: GenerateSummary | `"GenerateSummary"` |
| `data` | رشته | بله | نمونه: متن نمونه برای پردازش | `"متن نمونه برای پردازش"` |
| `temperature` | عدد اعشاری | خیر (پیش‌فرض: `1.0`) | نمونه: 1 | `1` |

**مهلت پیش‌فرض:** ۱۲۰ ثانیه — تولید متن با هوش مصنوعی زمان‌بر است.

```php
require_once __DIR__ . '/apiir/services/chat-gpt.php';

$result = apiir_chat_gpt('GenerateSummary', 'متن نمونه برای پردازش');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
"..."
```

**نکته:** `command` نام دستور (مانند `GenerateSummary`) و `data` متن ورودی است؛ `temperature` عدد اعشاری.

### ۶.۴۱ TextToSpeech — تبدیل متن به صوت با هوش مصنوعی بومی

**کاربرد:** تبدیل متن کوتاه به صوت با هوش مصنوعی بومی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `text` | رشته | بله | متن پیام | `"برای حضور در هر باشگاه یا تیم ملی شرایط را به طور کامل خواهد سنجید و به‌نوعی باید اوضاع برای همکاری فراهم باشد."` |
| `male` | بولین | بله | صدای گوینده آقا باشد یا خیر؟ | `true` |
| `ttsEngine` | عدد صحیح | بله | موتور هوشمند=1 موتور با هوش مصنوعی بومی=2 هوش مصنوعی خارجی=3 | `1` |

**مهلت پیش‌فرض:** ۱۲۰ ثانیه — تولید صوت با هوش مصنوعی زمان‌بر است.

```php
require_once __DIR__ . '/apiir/services/text-to-speech.php';

$result = apiir_text_to_speech('برای حضور در هر باشگاه یا تیم ملی شرایط را به طور کامل خواهد سنجید و به‌نوعی باید اوضاع برای همکاری فراهم باشد.', true, 1);

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
"..."
```

**نکته:** `ttsEngine`: موتور هوشمند=1، موتور با هوش مصنوعی بومی=2، هوش مصنوعی خارجی=3. برای متن‌های کوتاه.

### ۶.۴۲ Sana — استعلام سامانه ثنا

**کاربرد:** استعلام ثبت‌نام در سامانه ثنا با کد یا شناسه ملی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی یا شناسه ملی | `"0010007700"` |
| `isCompany` | بولین | بله | حقوقی یا حقیقی | `false` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/sana.php';

$result = apiir_sana('0010007700', false);

if (!$result['success']) {
    echo $result['message'];
    exit;
}

var_dump($result['data']);
```

**نمونه خروجی `data`:**
```json
true
```

**نکته:** برای اشخاص حقوقی `isCompany` را `true` بدهید.

### ۶.۴۳ UnpaidCheque — استعلام تعداد چک برگشتی

**کاربرد:** تعداد و مبلغ چک‌های برگشتی با کد ملی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `"0010007700"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/unpaid-cheque.php';

$result = apiir_unpaid_cheque('0010007700');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "count": 0,
  "sumAmount": 250000000,
  "sumBouncedAmount": 250000000
}
```

**نکته:** قابل ارائه به کسب‌وکارهای سطح ۲.

### ۶.۴۴ UnpaidChequeLite — استعلام تعداد چک برگشتی Lite

**کاربرد:** فقط تعداد چک‌های برگشتی با کد ملی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `"0010007700"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/unpaid-cheque-lite.php';

$result = apiir_unpaid_cheque_lite('0010007700');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "count": 0
}
```

### ۶.۴۵ UnpaidChequePro — استعلام تعداد چک برگشتی پرو

**کاربرد:** تعداد، مبلغ و فهرست چک‌های برگشتی با شعبه.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `"0010007700"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/unpaid-cheque-pro.php';

$result = apiir_unpaid_cheque_pro('0010007700');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** فقط به شرکت‌ها و سازمان‌ها قابل ارائه است.

### ۶.۴۶ ChequeColor — استعلام رنگ چک صیادی

**کاربرد:** رنگ اعتباری چک صیادی صادرکننده.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی یا شناسه ملی | `"0010007700"` |
| `isCompany` | بولین | بله | حقوقی یا حقیقی | `false` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/cheque-color.php';

$result = apiir_cheque_color('0010007700', false);

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "chequeColor": "سفید",
  "chequeColorCode": 1
}
```

**نکته:** `chequeColorCode`: سفید=1، زرد=2، نارنجی=3، قهوه‌ای=4، قرمز=5.

### ۶.۴۷ ChequeInfo — استعلام مشخصات چک صیادی

**کاربرد:** مشخصات چک صیادی با شناسه‌ی چک.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `chequeID` | رشته | بله | شناسه چک صیاد | `"111110010007700"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/cheque-info.php';

$result = apiir_cheque_info('111110010007700');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** `chequeType`: BANS عادی، CHD الکترونیک، CHS موردی، CHT بانکی.

### ۶.۴۸ License — استعلام اعتبار مجوز شغلی

**کاربرد:** اعتبار مجوز شغلی (پروانه کسب) با کد پیگیری.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `trackingCode` | رشته | بله | کد پیگیری مجوز | `"BL123456"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/license.php';

$result = apiir_license('BL123456');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

### ۶.۴۹ MedicalLicense — استعلام اعتبار پروانه پزشکی

**کاربرد:** اعتبار پروانه‌ی پزشکی با کد نظام پزشکی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `medicalCode` | رشته | بله | کد پیگیری مجوز | `"BL123456"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/medical-license.php';

$result = apiir_medical_license('BL123456');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** `licenses` آرایه‌ای از مجوزهاست و هر مجوز ممکن است `qrCodeBase64` داشته باشد.

### ۶.۵۰ ActiveLoans — استعلام تسهیلات فعال بانکی

**کاربرد:** تسهیلات فعال بانکی، مانده و معوقات با کد ملی.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی یا شناسه ملی | `"0010007700"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/active-loans.php';

$result = apiir_active_loans('0010007700');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** مبالغ به‌صورت عدد صحیح (int64) برمی‌گردند.

### ۶.۵۱ PassportStatus — استعلام وضعیت پاسپورت

**کاربرد:** وضعیت درخواست و اعتبار گذرنامه با کد ملی و موبایل.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `"0010007700"` |
| `mobile` | رشته | بله | موبایل با فرمت 09120001111 | `"09120000000"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/passport-status.php';

$result = apiir_passport_status('0010007700', '09120000000');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

### ۶.۵۲ DrivingScore — استعلام نمره منفی گواهینامه

**کاربرد:** نمره‌ی منفی و تعداد خلافی گواهینامه.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `"0010007700"` |
| `mobile` | رشته | بله | شماره موبایل | `"09120000000"` |
| `licenseNumber` | رشته | بله | شماره گواهینامه | `"20983905093"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/driving-score.php';

$result = apiir_driving_score('0010007700', '09120000000', '20983905093');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "licenseNumber": "9380904743",
  "negativeScore": 2,
  "offenseCount": 5,
  "rule": "-"
}
```

### ۶.۵۳ DrivingLisense — استعلام گواهینامه رانندگی قدیم

**کاربرد:** استعلام گواهینامه‌های رانندگی (نسخه‌ی قدیم).

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی یا شناسه ملی | `"0010007700"` |
| `mobile` | رشته | بله | موبایل با فرمت 09120001111 | `"09120000000"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/driving-lisense.php';

$result = apiir_driving_lisense('0010007700', '09120000000');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "lisenses": [
    {
      "nationalCode": "0010007700",
      "firstName": "علی",
      "lastName": "رضایی",
      "title": "پايه سوم",
      "requestDate": "1404/01/01",
      "confirmDate": "1404/01/02",
      "printDate": "1404/01/03",
      "postalBarcode": "1234567890235907093971s8003",
      "rahvarStatus": "تحويل به پست",
      "lisenseNumber": "17687675",
      "validYears": "10"
    }
  ]
}
```

**نکته:** املای مسیر (`DrivingLisense`) عیناً از OpenAPI حفظ شده است؛ `lisenses` آرایه است.

### ۶.۵۴ DrivingLicense — استعلام گواهینامه رانندگی جدید

**کاربرد:** استعلام گواهینامه‌های رانندگی (نسخه‌ی جدید).

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی یا شناسه ملی | `"0010007700"` |
| `mobile` | رشته | بله | موبایل با فرمت 09120001111 | `"09120000000"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/driving-license.php';

$result = apiir_driving_license('0010007700', '09120000000');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "licenses": [
    {
      "nationalCode": "0012345678",
      "firstName": "علی",
      "lastName": "رضایی",
      "licenseNumber": "9901234567",
      "licenseStatus": "تحويل به پست",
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

**نکته:** `licenses` آرایه است.

### ۶.۵۵ MilitaryStatus — استعلام خدمت سربازی

**کاربرد:** وضعیت نظام وظیفه با کد ملی و تاریخ تولد.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی شخص جهت استعلام وضعیت نظام وظیفه | `"0012345678"` |
| `birthDate` | رشته | بله | تاریخ تولد شخص به فرمت yyyy/mm/dd | `"1370/05/20"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/military-status.php';

$result = apiir_military_status('0012345678', '1370/05/20');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "isAllowed": false
}
```

**نکته:** تاریخ تولد به فرمت `yyyy/mm/dd` مانند `1370/05/20`.

### ۶.۵۶ ActivePlates — استعلام پلاک های فعال

**کاربرد:** فهرست پلاک‌های فعال یک فرد با کد ملی و موبایل.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی صاحب خودرو | `"0057684356"` |
| `mobile` | رشته | بله | شماره موبایل صاحب خودرو | `"09123456789"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/active-plates.php';

$result = apiir_active_plates('0057684356', '09123456789');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** `data` یک آرایه است و ممکن است خالی باشد؛ قبل از پیمایش `is_array` را بررسی کنید.

### ۶.۵۷ PlateHistory — استعلام تاریخچه پلاک

**کاربرد:** تاریخچه‌ی نصب و فک پلاک با کد ملی و شماره پلاک.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `"0010007700"` |
| `plateNumber` | رشته | بله | پلاک به فرمت : ایران 11 – 1111 ب 11 | `"ایران 11 – 1111 ب 11"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/plate-history.php';

$result = apiir_plate_history('0010007700', 'ایران 11 – 1111 ب 11');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** پلاک به فرمت `ایران 11 – 1111 ب 11`.

### ۶.۵۸ VehicleCard — استعلام کارت و سند خودرو

**کاربرد:** وضعیت کارت و سند خودرو با کد ملی و پلاک.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `"0010007700"` |
| `plateNumber` | رشته | بله | پلاک به فرمت : ایران 11 – 1111 ب 11 | `"ایران 11 – 1111 ب 11"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/vehicle-card.php';

$result = apiir_vehicle_card('0010007700', 'ایران 11 – 1111 ب 11');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "cardPostalBarcode": "1234567890",
  "cardStatus": {
    "id": 1,
    "description": "فعال"
  },
  "cardIssuanceDate": "2025-01-01T00:00:00",
  "cardPrintDate": "2025-01-02T00:00:00",
  "isSmart": true,
  "cardType": {
    "id": 1,
    "description": "نوع A"
  },
  "documentStatus": 1,
  "documentIssuanceDate": "2025-01-03T00:00:00",
  "documentPrintDate": "2025-01-04T00:00:00",
  "documentType": {
    "id": 1,
    "description": "نوع سند A"
  }
}
```

**نکته:** طبق توضیح OpenAPI فرمت صحیح پلاک `635ب11ایران20` است؛ نمونه‌ی پارامتر `ایران 11 – 1111 ب 11` را نشان می‌دهد.

### ۶.۵۹ VehicleInfo — استعلام مشخصات و مدل خودرو

**کاربرد:** شماره موتور، شاسی، VIN و مدل خودرو با کد ملی و پلاک.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | کد ملی | `"0010007700"` |
| `plateNumber` | رشته | بله | پلاک به فرمت : ایران 11 – 1111 ب 11 | `"ایران 11 – 1111 ب 11"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/vehicle-info.php';

$result = apiir_vehicle_info('0010007700', 'ایران 11 – 1111 ب 11');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "name": "پژو 206",
  "engineNumber": "MHA882UJJAJOAQ",
  "chassisNumber": "N9JINJWJ2NXVAI31",
  "vin": "UK3939028JMJ3P202",
  "model": 1403
}
```

**نکته:** پلاک را از چپ به راست وارد کنید: عدد، حرف، عدد سه‌رقمی و سپس عدد دورقمی بخش ایران؛ نمونه: `11188ب12`.

### ۶.۶۰ VehicleViolation — وب سرویس استعلام خلافی خودرو

**کاربرد:** فهرست و مبلغ خلافی‌های خودرو.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `nationalCode` | رشته | بله | نمونه: 0010007700 | `"0010007700"` |
| `mobile` | رشته | بله | نمونه: 09120001111 | `"09120001111"` |
| `plateNumber` | رشته | بله | پلاک به فرمت : ایران 11 – 1111 ب 11 | `"ایران 11 – 1111 ب 11"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/vehicle-violation.php';

$result = apiir_vehicle_violation('0010007700', '09120001111', 'ایران 11 – 1111 ب 11');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "violations": [
    {
      "id": "A9F3C21B",
      "type": "توقف دوبله در معابر",
      "description": "الصاقی",
      "code": "2085",
      "price": 600000,
      "city": "تهران",
      "location": "تهران، ولیعصر، بهرامی",
      "serial": "999999999_99",
      "dataValue": "",
      "barcode": "BC-784512369",
      "license": "552411188",
      "billId": "12345678",
      "paymentId": "987654321",
      "date": "1402/07/15 - 11:30",
      "dateEn": "2023-10-07T11:30:00",
      "isPayable": true,
      "policemanCode": "POL-2215",
      "hasImage": false
    }
  ],
  "totalAmount": 600000,
  "count": 600000
}
```

**نکته:** پلاک به فرمت `ایران 11 – 1111 ب 11`؛ `violations` آرایه است.

### ۶.۶۱ NationalityStatus — استعلام وضعیت اتباع

**کاربرد:** اعتبار کارت اتباع با کد و نوع کد.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `code` | رشته | بله | کد | `"121302310622"` |
| `codeType` | عدد صحیح | بله | کد شناسایی تبعه=1 فیدا=2 شناسه فراگیر ناجا=3 کد یکتا=4 | `2` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/nationality-status.php';

$result = apiir_nationality_status('121302310622', 2);

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** `codeType`: کد شناسایی تبعه=1، فیدا=2، شناسه فراگیر ناجا=3، کد یکتا=4.

### ۶.۶۲ WatterBill — وب سرویس قبض آب

**کاربرد:** مبلغ و شناسه پرداخت قبض آب با شناسه قبض.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `billID` | رشته | بله | شناسه قبض | `"1100151403410"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/watter-bill.php';

$result = apiir_watter_bill('1100151403410');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "amount": 150000,
  "billID": "1100151403410",
  "payID": "987654321",
  "date": "1404/01/01"
}
```

**نکته:** املای مسیر (`WatterBill`) عیناً از OpenAPI حفظ شده است.

### ۶.۶۳ WatterBillInfo — وب سرویس قبض آب با جزئیات

**کاربرد:** قبض آب به‌همراه مشخصات مشترک.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `billID` | رشته | بله | شناسه قبض | `"1100151403410"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/watter-bill-info.php';

$result = apiir_watter_bill_info('1100151403410');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** املای مسیر (`WatterBillInfo`) عیناً از OpenAPI حفظ شده است.

### ۶.۶۴ GasBill — وب سرویس قبض گاز

**کاربرد:** مبلغ و شناسه پرداخت قبض گاز.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `billID` | رشته | بله | شناسه قبض | `"1100151403410"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/gas-bill.php';

$result = apiir_gas_bill('1100151403410');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "amount": 150000,
  "billID": "1100151403410",
  "payID": "987654321",
  "date": "1404/01/01"
}
```

### ۶.۶۵ GasBillInfo — وب سرویس قبض گاز با جزئیات

**کاربرد:** قبض گاز به‌همراه مشخصات اشتراک.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `billID` | رشته | بله | شناسه اشتراک | `"1100151403410"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/gas-bill-info.php';

$result = apiir_gas_bill_info('1100151403410');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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

**نکته:** در این سرویس `billID` طبق OpenAPI «شناسه اشتراک» است.

### ۶.۶۶ PowerBill — وب سرویس قبض برق

**کاربرد:** مبلغ و شناسه پرداخت قبض برق.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `billID` | رشته | بله | شناسه قبض | `"1100151403410"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/power-bill.php';

$result = apiir_power_bill('1100151403410');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
```json
{
  "amount": 150000,
  "billID": "1100151403410",
  "payID": "987654321",
  "date": "1404/01/01"
}
```

### ۶.۶۷ PowerBillInfo — وب سرویس قبض برق با جزئیات

**کاربرد:** قبض برق به‌همراه مشخصات مشترک.

| پارامتر | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `billID` | رشته | بله | شناسه قبض | `"1100151403410"` |

**مهلت پیش‌فرض:** ۳۰ ثانیه (`APIIR_TIMEOUT`) — استعلام سبک، از تنظیم سراسری.

```php
require_once __DIR__ . '/apiir/services/power-bill-info.php';

$result = apiir_power_bill_info('1100151403410');

if (!$result['success']) {
    echo $result['message'];
    exit;
}

print_r($result['data']);
```

**نمونه خروجی `data`:**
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


---

## ۷. سناریوهای پرکاربرد

الگوی ثابت در همه‌ی سناریوها: **اعتبارسنجی ورودی قبل از ارسال** (تا اعتبار حساب بابت درخواست نامعتبر مصرف نشود) → **یک فراخوانی** → بررسی `success` → تفسیر `data` مطابق نوع آن → پیام مناسب به کاربر. **شکست یعنی توقف:** پس از `success === false` برنامه پیام را نمایش می‌دهد و متوقف می‌شود؛ هیچ فراخوانی خودکار دوم، هیچ fallback خودکار به سرویس دیگر و هیچ تلاش مجددی وجود ندارد.

### ۷.۱ ارسال کد یک‌بارمصرف پیامکی — `data` از نوع boolean (الگوی مقدار با انقضا)

کد سمت برنامه با `random_int` تولید می‌شود، همراه زمان انقضا در `$_SESSION` ذخیره می‌شود و ارسال مجدد محدودیت زمانی دارد.

**ارسال کد:**

```php
session_start();
require_once __DIR__ . '/apiir/services/sms-otp.php';

$mobile = '09120000000';
// ۱) اعتبارسنجی ورودی و محدودیت ارسال مجدد (حداقل ۱۲۰ ثانیه بین دو ارسال)
if (!preg_match('/^09\d{9}$/', $mobile)) {
    echo 'شماره موبایل نامعتبر است.';
    exit;
}
if (isset($_SESSION['otp']) && time() - $_SESSION['otp']['sentAt'] < 120) {
    echo 'لطفاً کمی بعد دوباره تلاش کنید.';
    exit;
}
// ۲) تولید کد سمت برنامه و ذخیره با انقضا (۳ دقیقه)
$code = (string)random_int(100000, 999999);
$_SESSION['otp'] = ['code' => $code, 'mobile' => $mobile, 'expires' => time() + 180, 'sentAt' => time()];
// ۳) یک فراخوانی — شکست یعنی توقف
$result = apiir_sms_otp($code, $mobile);
if (!$result['success']) {
    unset($_SESSION['otp']);
    echo $result['message'];
    exit;
}
echo 'کد ارسال شد.';
```

**بررسی کد واردشده:** مقایسه + انقضا + حذف پس از مصرف.

```php
session_start();

$input = isset($_POST['code']) ? (string)$_POST['code'] : '';
$otp   = isset($_SESSION['otp']) ? $_SESSION['otp'] : null;

if ($otp === null || time() > $otp['expires']) {
    echo 'کد منقضی شده است. دوباره درخواست دهید.';
    exit;
}

unset($_SESSION['otp']); // حذف پس از مصرف — چه درست چه غلط

echo hash_equals($otp['code'], $input) ? 'کد تایید شد.' : 'کد اشتباه است.';
```

> **هشدار:** کد را هرگز در پاسخ HTTP، خروجی JSON یا لاگ برنامه برنگردانید.

### ۷.۲ ارسال پیامک خدماتی — `data` از نوع عدد صحیح

```php
require_once __DIR__ . '/apiir/services/send-sms.php';

$mobiles = ['09120000000', '09121112222'];
$message = 'کاربر گرامی بسته شما با شماره 1828772 به پست ارسال شد';

// ۱) اعتبارسنجی ورودی قبل از ارسال
foreach ($mobiles as $mobile) {
    if (!preg_match('/^09\d{9}$/', $mobile)) {
        echo 'شماره نامعتبر: ' . $mobile;
        exit;
    }
}

// ۲) یک فراخوانی
$result = apiir_send_sms($message, $mobiles);

// ۳) شکست یعنی توقف
if (!$result['success']) {
    echo $result['message'];
    exit;
}

// ۴) تفسیر data (عدد صحیح)
echo 'نتیجه‌ی ارسال: ' . (int)$result['data'];
```

### ۷.۳ استعلام نام دارنده شبا — `data` از نوع آبجکت

```php
require_once __DIR__ . '/apiir/services/iban-info.php';

$iban = 'IR820540102680020817909002';

// ۱) اعتبارسنجی ورودی قبل از ارسال
if (!preg_match('/^IR\d{24}$/', $iban)) {
    echo 'شماره شبا نامعتبر است.';
    exit;
}

// ۲) یک فراخوانی
$result = apiir_iban_info($iban);

// ۳) شکست یعنی توقف
if (!$result['success']) {
    echo $result['message'];
    exit;
}

// ۴) تفسیر data (آبجکت) — فقط بعد از success
$info = is_array($result['data']) ? $result['data'] : [];
echo 'دارنده: ' . ($info['name'] ?? '-')
    . ' | بانک: ' . ($info['bankName'] ?? '-')
    . ' | وضعیت: ' . (!empty($info['active']) ? 'فعال' : 'غیرفعال');
```

---

## ۸. تست بدون هزینه

سرویس `Echo` روی `https://s.api.ir/api/sandbox/echo` بدون هزینه، بدون نیاز به اعتبار و بدون استعلام است و ساختار پاسخ آن با بقیه‌ی سرویس‌ها یکسان است. با آن صحت کلید، باز بودن مسیر شبکه و فعال بودن `curl` را بررسی کنید. این سرویس در OpenAPI وجود دارد و تابع آن `apiir_echo` در [echo.php](services/echo.php) است.

```php
require_once __DIR__ . '/apiir/services/echo.php';

$result = apiir_echo('علی');

if (!$result['success']) {
    echo 'اتصال یا کلید مشکل دارد: ' . $result['message'] . ' (code: ' . $result['code'] . ')';
    exit;
}

echo $result['data']['greeting'];                                 // مثلاً: سلام علی
echo ' | tokenStatus: ' . var_export($result['data']['tokenStatus'], true);
```

اگر `success` برابر `true` بود، کلید، شبکه و `curl` همگی درست کار می‌کنند.

---

## ۹. مدیریت خطا

**قاعده‌ی تفسیر خروجی:** فقط `success` را بررسی کنید. `success = true` یعنی پاسخ پردازش شده و قابل استفاده است و `data` نتیجه‌ی موردنظر را دارد. هر چیزی غیر از آن یعنی ناموفق؛ دلیل در `message` و معادل عددی همان دلیل در `code` است. مقدار `code` (از جمله `0`) رسیدن یا نرسیدن درخواست به سرور را تعیین نمی‌کند و نباید بر اساس آن تصمیم گرفت.

OpenAPI رسمی جدول کد خطا تعریف نکرده است؛ تنها کد مستند: `code = 401` یعنی مشکل کلید (کلید تنظیم‌نشده، نامعتبر یا محدودشده به IP دیگر).

کد HTTP در این SDK وجود ندارد. همه‌ی پاسخ‌ها، حتی ۴۰۱ یا ۵۰۰، با همان قالب `success / code / message / data` برمی‌گردند و هیچ استثنایی به کد شما نمی‌رسد.

**خطاهای رایج و راه‌حل:**

| علامت | علت احتمالی | راه‌حل |
|---|---|---|
| `code = 401` | کلید در `config.php` تنظیم نشده یا نامعتبر است | کلید را از `https://p.api.ir` کپی کنید؛ محدودیت IP کلید را بررسی کنید |
| `message` حاوی `Could not resolve host` یا `Connection` | مسیر خروجی سرور به `s.api.ir` بسته است | فایروال یا پروکسی سرور را بررسی کنید |
| `message` حاوی `SSL certificate` | گواهی‌های ریشه‌ی سرور قدیمی است | گواهی‌های ریشه را به‌روز کنید (بخش ۳، اعتبارسنجی SSL) |
| `message` حاوی `Timeout` یا `timed out` | مهلت پاسخ تمام شده | `$timeout` همان فراخوانی را بیشتر کنید (بخش ۳) |
| خطای `Call to undefined function curl_init` | افزونه‌ی `curl` روی هاست غیرفعال است | افزونه‌ی `curl` را فعال کنید |
| `success = false` با پیام مربوط به اعتبار | اعتبار حساب ناکافی است | حساب را در `https://p.api.ir` شارژ کنید |

> **از حلقه‌ی بی‌نهایت بپرهیزید.** پس از `success = false` هرگز به‌صورت خودکار دوباره تلاش نکنید؛ هر فراخوانی ممکن است اعتبار مصرف کند و تلاش مجدد خودکار می‌تواند در چند ثانیه اعتبار حساب را تمام کند. پیام را نمایش دهید و متوقف شوید.

---

## ۱۰. نکات امنیتی

- **کلید در گیت نرود.** `config.php` را در `.gitignore` قرار دهید یا کلید را قبل از commit پاک کنید.
- **پس از تحویل پروژه کلید را حذف کنید** و مالک پروژه کلید خودش را در `https://p.api.ir` بسازد؛ مسئولیت استعلام‌ها با مالک کلید است.
- **روی فرم‌ها قفل ضد ارسال دوباره بگذارید** (غیرفعال کردن دکمه پس از کلیک و توکن یک‌بارمصرف فرم) تا یک کاربر با چند کلیک چند استعلام مصرف نکند.
- **ورودی کاربر را قبل از ارسال اعتبارسنجی کنید** (قالب کد ملی، موبایل، شبا، کد پستی) تا اعتبار بابت درخواست نامعتبر مصرف نشود.
- **محدودیت IP** را برای کلیدهای سرور از پنل فعال کنید و برای هر نرم‌افزار یک کلید مجزا بسازید.
- `APIIR_SSL_VERIFY` را `true` نگه دارید.

---

## ۱۱. پشتیبانی و منابع

| منبع | آدرس |
|---|---|
| پنل کاربری | `https://p.api.ir` |
| نمونه‌کد سایر زبان‌ها | `https://s.api.ir/code` |
| OpenAPI به‌روز | `https://s.api.ir/json` |
| مستندات Postman | `https://documenter.getpostman.com/view/40733477/2sAYJ7gJsi` |
| وضعیت و اپتایم سرویس‌ها | `https://status.api.ir/status/api-ir` |
| ایمیل | `info@api.ir` |
| تلفن | `90002244` |
| وب‌سایت | `https://api.ir` |
