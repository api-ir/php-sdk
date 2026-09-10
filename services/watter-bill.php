<?php
/**
 * API.IR PHP SDK
 * وب سرویس قبض آب
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * مبلغ و شناسه پرداخت قبض آب با شناسه قبض
 *
 * @param string $billID  شناسه قبض
 * @param int    $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای amount, billID, payID, date است
 */
function apiir_watter_bill($billID, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/WatterBill', [
        'billID' => $billID
    ], $timeout);
}
