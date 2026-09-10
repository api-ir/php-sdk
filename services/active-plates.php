<?php
/**
 * API.IR PHP SDK
 * استعلام پلاک های فعال
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * فهرست پلاک‌های فعال یک فرد با کد ملی و موبایل
 *
 * @param string $nationalCode کد ملی صاحب خودرو
 * @param string $mobile       شماره موبایل صاحب خودرو
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آرایه‌ای از آبجکت با فیلدهای nationalCode, plateNumber, revoked, revokedDate, revokedDescription, serialNumber است
 */
function apiir_active_plates($nationalCode, $mobile, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/ActivePlates', [
        'nationalCode' => $nationalCode,
        'mobile'       => $mobile
    ], $timeout);
}
