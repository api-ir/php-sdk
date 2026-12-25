<?php
/**
 * API.IR PHP SDK
 * وب سرویس قبض برق با جزئیات
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * وضعیت پرداخت قبض برق به‌همراه مشخصات مشترک
 *
 * @param string $billID  شناسه قبض
 * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['amount']
 */
function apiir_power_bill_info($billID, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/PowerBillInfo', [
        'billID' => (string)$billID,
    ], $timeout);
}
