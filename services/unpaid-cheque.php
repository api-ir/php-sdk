<?php
/**
 * API.IR PHP SDK
 * استعلام تعداد چک برگشتی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام تعداد و مبلغ چک‌های برگشتی (سطح ۲)
 *
 * @param string $nationalCode کد ملی
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['count']
 */
function apiir_unpaid_cheque($nationalCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/UnpaidCheque', [
        'nationalCode' => (string)$nationalCode,
    ], $timeout);
}
