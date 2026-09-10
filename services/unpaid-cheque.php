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
 * تعداد و مبلغ چک‌های برگشتی با کد ملی
 *
 * @param string $nationalCode کد ملی
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای count, sumAmount, sumBouncedAmount است
 */
function apiir_unpaid_cheque($nationalCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/UnpaidCheque', [
        'nationalCode' => $nationalCode
    ], $timeout);
}
