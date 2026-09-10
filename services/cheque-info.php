<?php
/**
 * API.IR PHP SDK
 * استعلام مشخصات چک صیادی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * مشخصات چک صیادی با شناسه‌ی چک
 *
 * @param string $chequeID شناسه چک صیاد
 * @param int    $timeout  مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای iban, issuedDate, expirationDate, serialNumber, seriesNumber, chequeType, branchCode, name است
 */
function apiir_cheque_info($chequeID, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/ChequeInfo', [
        'chequeID' => $chequeID
    ], $timeout);
}
