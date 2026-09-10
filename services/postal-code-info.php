<?php
/**
 * API.IR PHP SDK
 * سرویس استعلام کدپستی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * دریافت آدرس دقیق از کد پستی
 *
 * @param string $postalCode کد پستی
 * @param int    $timeout    مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای province, city, town, district, street, street2, number, floor, sideFloor, buildingName, description, address است
 */
function apiir_postal_code_info($postalCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/PostalCodeInfo', [
        'postalCode' => $postalCode
    ], $timeout);
}
