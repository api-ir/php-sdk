<?php
/**
 * API.IR PHP SDK
 * استعلام تعداد چک برگشتی Lite
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * فقط تعداد چک‌های برگشتی با کد ملی
 *
 * @param string $nationalCode کد ملی
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای count است
 */
function apiir_unpaid_cheque_lite($nationalCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/UnpaidChequeLite', [
        'nationalCode' => $nationalCode
    ], $timeout);
}
