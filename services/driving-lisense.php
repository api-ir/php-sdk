<?php
/**
 * API.IR PHP SDK
 * استعلام گواهینامه رانندگی قدیم
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام گواهینامه‌های رانندگی (نسخه‌ی قدیم)
 *
 * @param string $nationalCode کد ملی یا شناسه ملی
 * @param string $mobile       موبایل با فرمت 09120001111
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای lisenses است
 */
function apiir_driving_lisense($nationalCode, $mobile, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/DrivingLisense', [
        'nationalCode' => $nationalCode,
        'mobile'       => $mobile
    ], $timeout);
}
