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
 * استعلام رنگ چک صیادی برای سنجش ریسک معامله
 *
 * @param string $nationalCode کد ملی یا شناسه ملی
 * @param bool   $isCompany    شخص حقوقی true و شخص حقیقی false
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['chequeColor']
 */
function apiir_cheque_color($nationalCode, $isCompany, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/ChequeColor', [
        'nationalCode' => (string)$nationalCode,
        'isCompany'    => (bool)$isCompany,
    ], $timeout);
}
