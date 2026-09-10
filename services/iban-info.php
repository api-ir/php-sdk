<?php
/**
 * API.IR PHP SDK
 * استعلام نام دارنده شبا
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * دریافت نام دارنده، بانک و وضعیت فعال بودن شبا
 *
 * @param string $iban    شماره شبا 26 رقمی به فرمت IR000000000000000000000000
 * @param int    $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای name, bankName, active است
 */
function apiir_iban_info($iban, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/IbanInfo', [
        'iban' => $iban
    ], $timeout);
}
