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
 * دریافت نام مالک کارت بانکی
 *
 * @param string $cardNumber شماره کارت بانکی
 * @param int    $timeout    مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای name است
 */
function apiir_card_info($cardNumber, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/CardInfo', [
        'cardNumber' => $cardNumber
    ], $timeout);
}
