<?php
/**
 * API.IR PHP SDK
 * استعلام تسهیلات فعال بانکی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * تسهیلات فعال بانکی، مانده و معوقات با کد ملی
 *
 * @param string $nationalCode کد ملی یا شناسه ملی
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای count, info است
 */
function apiir_active_loans($nationalCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/ActiveLoans', [
        'nationalCode' => $nationalCode
    ], $timeout);
}
