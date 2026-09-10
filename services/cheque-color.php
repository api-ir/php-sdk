<?php
/**
 * API.IR PHP SDK
 * استعلام رنگ چک صیادی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * رنگ اعتباری چک صیادی صادرکننده
 *
 * @param string $nationalCode کد ملی یا شناسه ملی
 * @param bool   $isCompany    حقوقی یا حقیقی
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای chequeColor, chequeColorCode است
 */
function apiir_cheque_color($nationalCode, $isCompany, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/ChequeColor', [
        'nationalCode' => $nationalCode,
        'isCompany'    => (bool)$isCompany
    ], $timeout);
}
