<?php
/**
 * API.IR PHP SDK
 * وب سرویس قبض گاز با جزئیات
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * وضعیت پرداخت قبض گاز به‌همراه مشخصات اشتراک
 *
 * @param string $billID  شناسه اشتراک
 * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['amount']
 */
function apiir_gas_bill_info($billID, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/GasBillInfo', [
        'billID' => (string)$billID,
    ], $timeout);
}
