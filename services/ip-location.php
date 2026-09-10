<?php
/**
 * API.IR PHP SDK
 * وب سرویس تشخیص موقعیت IP
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * دریافت موقعیت جغرافیایی یک آدرس IPv4
 *
 * @param string $ip      آی پی ورژن 4
 * @param int    $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای query, status, country, countryCode, region, regionName, city, zip, lat, lon, timezone, isp, org, as است
 */
function apiir_ip_location($ip, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/IPLocation', [
        'ip' => $ip
    ], $timeout);
}
