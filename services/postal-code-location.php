<?php
/**
 * API.IR PHP SDK
 * سرویس دریافت لوکیشن با کدپستی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * دریافت مختصات و لینک نقشه از کد پستی
 *
 * @param string $postalCode کد پستی
 * @param int    $timeout    مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای mapUrl, lat, long است
 */
function apiir_postal_code_location($postalCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/PostalCodeLocation', [
        'postalCode' => $postalCode
    ], $timeout);
}
