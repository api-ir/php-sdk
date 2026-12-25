<?php
/**
 * API.IR PHP SDK
 * تطبیق کد ملی با شبا
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * اطمینان از تعلق شماره شبا به کد ملی مشتری
 *
 * @param string $nationalCode کد ملی
 * @param string $birthDate    تاریخ تولد شمسی با قالب 1370/1/1
 * @param string $iban         شماره شبا ۲۶ نویسه‌ای با پیشوند IR
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array مقدار $result['data'] برابر true یعنی تطابق دارد
 */
function apiir_iban_match($nationalCode, $birthDate, $iban, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/IbanMatch', [
        'nationalCode' => (string)$nationalCode,
        'birthDate'    => (string)$birthDate,
        'iban'         => (string)$iban,
    ], $timeout);
}
