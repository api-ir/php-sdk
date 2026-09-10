<?php
/**
 * API.IR PHP SDK
 * تبدیل لوکیشن به آدرس
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * تبدیل مختصات جغرافیایی به استان، شهر و آدرس
 *
 * @param float $latitude  طول جغرافیایی
 * @param float $longitude عرض جغرافیایی
 * @param int   $timeout   مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای province, city, address است
 */
function apiir_geo_to_address($latitude, $longitude, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/GeoToAddress', [
        'latitude'  => (float)$latitude,
        'longitude' => (float)$longitude
    ], $timeout);
}
