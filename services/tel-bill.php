<?php
/**
 * API.IR PHP SDK
 * وب سرویس قبض تلفن ثابت
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * بررسی وضعیت پرداخت و بدهی قبض تلفن ثابت
 *
 * @param string $tel     شماره تلفن ثابت همراه با کد شهر
 * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['amount']
 */
function apiir_tel_bill($tel, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/TelBill', [
        'tel' => (string)$tel,
    ], $timeout);
}
