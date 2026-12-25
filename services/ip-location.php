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
 * دریافت موقعیت جغرافیایی یک IP
 *
 * @param string $ip      نشانی IP نسخه‌ی ۴
 * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['country']
 */
function apiir_ip_location($ip, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/IPLocation', [
        'ip' => (string)$ip,
    ], $timeout);
}
