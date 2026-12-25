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
 * استعلام مشخصات کامل چک صیادی با شناسه چک
 *
 * @param string $chequeID شناسه چک صیادی
 * @param int    $timeout  مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['name']
 */
function apiir_cheque_info($chequeID, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/ChequeInfo', [
        'chequeID' => (string)$chequeID,
    ], $timeout);
}
