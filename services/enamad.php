<?php
/**
 * API.IR PHP SDK
 * استعلام دارنده اینماد
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام وضعیت نماد اعتماد الکترونیکی یک وب‌سایت
 *
 * @param string $domain  نام دامنه
 * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['title']
 */
function apiir_enamad($domain, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/Enamad', [
        'domain' => (string)$domain,
    ], $timeout);
}
