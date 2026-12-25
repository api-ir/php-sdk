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
 * دریافت موقعیت جغرافیایی یک کد پستی
 *
 * @param string $postalCode کد پستی ۱۰ رقمی
 * @param int    $timeout    مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['mapUrl']
 */
function apiir_postal_code_location($postalCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/PostalCodeLocation', [
        'postalCode' => (string)$postalCode,
    ], $timeout);
}
