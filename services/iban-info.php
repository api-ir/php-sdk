<?php
/**
 * API.IR PHP SDK
 * استعلام نام دارنده شبا
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام نام شخص، نام بانک و فعال بودن شبا
 *
 * @param string $iban    شماره شبا ۲۶ نویسه‌ای با پیشوند IR
 * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['name']
 */
function apiir_iban_info($iban, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/IbanInfo', [
        'iban' => (string)$iban,
    ], $timeout);
}
