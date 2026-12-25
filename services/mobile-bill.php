<?php
/**
 * API.IR PHP SDK
 * وب سرویس قبض موبایل
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * بررسی وضعیت پرداخت و بدهی قبض موبایل
 *
 * @param string $mobile  شماره موبایل
 * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['amount']
 */
function apiir_mobile_bill($mobile, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/MobileBill', [
        'mobile' => (string)$mobile,
    ], $timeout);
}
