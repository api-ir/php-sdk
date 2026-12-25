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
 * استعلام تعداد، مبلغ و فهرست چک‌های برگشتی با شعبه
 *
 * @param string $nationalCode کد ملی
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['chequeList']
 */
function apiir_unpaid_cheque_pro($nationalCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/UnpaidChequePro', [
        'nationalCode' => (string)$nationalCode,
    ], $timeout);
}
