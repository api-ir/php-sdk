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
 * تشخیص ایرانی بودن IP کاربر
 *
 * @param string $ip      نشانی IP نسخه‌ی ۴
 * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array مقدار $result['data'] برابر true یعنی آی‌پی ایرانی است
 */
function apiir_ip_is_iran($ip, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/IPIsIran', [
        'ip' => (string)$ip,
    ], $timeout);
}
