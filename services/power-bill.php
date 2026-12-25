<?php
/**
 * API.IR PHP SDK
 * وب سرویس قبض برق
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * بررسی وضعیت پرداخت و بدهی قبض برق
 *
 * @param string $billID  شناسه قبض
 * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['amount']
 */
function apiir_power_bill($billID, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/PowerBill', [
        'billID' => (string)$billID,
    ], $timeout);
}
