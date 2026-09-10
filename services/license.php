<?php
/**
 * API.IR PHP SDK
 * استعلام اعتبار مجوز شغلی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * اعتبار مجوز شغلی (پروانه کسب) با کد پیگیری
 *
 * @param string $trackingCode کد پیگیری مجوز
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای title, trackingCode, isuuer, fullName, fatherName, nationalCode, phone, issueDate, expireDate, province, city, address, postalCode است
 */
function apiir_license($trackingCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/License', [
        'trackingCode' => $trackingCode
    ], $timeout);
}
