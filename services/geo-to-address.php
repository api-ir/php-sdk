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
 * @param float $latitude  مختصات Latitude
 * @param float $longitude مختصات Longitude
 * @param int   $timeout   مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['city']
 */
function apiir_geo_to_address($latitude, $longitude, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/GeoToAddress', [
        'latitude'  => (float)$latitude,
        'longitude' => (float)$longitude,
    ], $timeout);
}
