<?php
/**
 * API.IR PHP SDK
 * وب سرویس قبض آب با جزئیات
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * قبض آب به‌همراه مشخصات مشترک
 *
 * @param string $billID  شناسه قبض
 * @param int    $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای info, print, amount, billID, payID, date است
 */
function apiir_watter_bill_info($billID, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/WatterBillInfo', [
        'billID' => $billID
    ], $timeout);
}
