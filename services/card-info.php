<?php
/**
 * API.IR PHP SDK
 * استعلام نام مالک کارت بانکی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام نام صاحب یک کارت بانکی
 *
 * @param string $cardNumber شماره کارت بانکی ۱۶ رقمی
 * @param int    $timeout    مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['name']
 */
function apiir_card_info($cardNumber, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/CardInfo', [
        'cardNumber' => (string)$cardNumber,
    ], $timeout);
}
