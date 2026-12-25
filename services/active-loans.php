<?php
/**
 * API.IR PHP SDK
 * استعلام تسهیلات فعال بانکی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام تسهیلات و وام‌های فعال، مانده بدهی و معوقات
 *
 * @param string $nationalCode کد ملی یا شناسه ملی
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['count']
 */
function apiir_active_loans($nationalCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/ActiveLoans', [
        'nationalCode' => (string)$nationalCode,
    ], $timeout);
}
