<?php
/**
 * API.IR PHP SDK
 * سرویس تبدیل کارت به شبا
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * تبدیل شماره کارت به شبا با نام دارنده و بانک
 *
 * @param string $cardNumber نمونه: 6037990000000000
 * @param int    $timeout    مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای name, iban, bankName است
 */
function apiir_card_to_iban($cardNumber, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/CardToIban', [
        'cardNumber' => $cardNumber
    ], $timeout);
}
