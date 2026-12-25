<?php
/**
 * API.IR PHP SDK
 * سرویس استعلام کدپستی نسخه Pro
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام آدرس دقیق کد پستی به‌همراه موقعیت جغرافیایی
 *
 * @param string $postalCode کد پستی ۱۰ رقمی
 * @param int    $timeout    مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['address']
 */
function apiir_postal_code_pro($postalCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/PostalCodePro', [
        'postalCode' => (string)$postalCode,
    ], $timeout);
}
