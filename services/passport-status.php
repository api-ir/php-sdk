<?php
/**
 * API.IR PHP SDK
 * استعلام وضعیت پاسپورت
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * وضعیت درخواست و اعتبار گذرنامه با کد ملی و موبایل
 *
 * @param string $nationalCode کد ملی
 * @param string $mobile       موبایل با فرمت 09120001111
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای hasRequest, requestStatus, requestDate, postalTrackingCode, hasPassport, passportNumber, issueDate, expirationDate, passportStatus, personFound است
 */
function apiir_passport_status($nationalCode, $mobile, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/PassportStatus', [
        'nationalCode' => $nationalCode,
        'mobile'       => $mobile
    ], $timeout);
}
