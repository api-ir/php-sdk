<?php
/**
 * API.IR PHP SDK
 * استعلام شبا با شماره حساب
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام شماره شبای متعلق به یک شماره حساب بانکی
 *
 * @param string      $accountNumber شماره حساب بانکی
 * @param string|null $bankCode      کد سه‌رقمی بانک؛ فهرست کدها در نکته آمده است
 * @param int         $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['iban']
 */
function apiir_bank_account_info($accountNumber, $bankCode = null, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/BankAccountInfo', [
        'accountNumber' => (string)$accountNumber,
        'bankCode'      => $bankCode === null ? null : (string)$bankCode,
    ], $timeout);
}
