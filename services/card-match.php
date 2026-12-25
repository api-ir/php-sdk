<?php
/**
 * API.IR PHP SDK
 * تطبیق کد ملی با کارت بانکی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * اطمینان از تعلق کارت بانکی به کد ملی مشتری
 *
 * @param string $nationalCode کد ملی
 * @param string $birthDate    تاریخ تولد شمسی با قالب 1370/1/1
 * @param string $cardNumber   شماره کارت بانکی ۱۶ رقمی
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array مقدار $result['data'] برابر true یعنی تطابق دارد
 */
function apiir_card_match($nationalCode, $birthDate, $cardNumber, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/CardMatch', [
        'nationalCode' => (string)$nationalCode,
        'birthDate'    => (string)$birthDate,
        'cardNumber'   => (string)$cardNumber,
    ], $timeout);
}
