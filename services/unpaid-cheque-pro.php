<?php
/**
 * API.IR PHP SDK
 * استعلام تعداد چک برگشتی پرو
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * تعداد، مبلغ و فهرست چک‌های برگشتی با شعبه
 *
 * @param string $nationalCode کد ملی
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای nationalCode, legalId, name, count, chequeList است
 */
function apiir_unpaid_cheque_pro($nationalCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/UnpaidChequePro', [
        'nationalCode' => $nationalCode
    ], $timeout);
}
