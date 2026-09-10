<?php
/**
 * API.IR PHP SDK
 * وب سرویس تشخیص IP ایرانی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * تشخیص ایرانی بودن یک آدرس IPv4
 *
 * @param string $ip      آی پی ورژن 4
 * @param int    $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data از نوع boolean است
 */
function apiir_ip_is_iran($ip, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/IPIsIran', [
        'ip' => $ip
    ], $timeout);
}
