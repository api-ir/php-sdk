<?php
/**
 * API.IR PHP SDK
 * Echo
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * تست و پیاده‌سازی رایگان با ساختاری یکسان با سایر وب‌سرویس‌ها
 *
 * @param string $name    نام شما
 * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['greeting']
 */
function apiir_echo($name, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/Sandbox/Echo', [
        'name' => (string)$name,
    ], $timeout);
}
