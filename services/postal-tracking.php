<?php
/**
 * API.IR PHP SDK
 * سرویس رهیگیری بسته پستی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * رهگیری مرسوله‌ی پستی با کد رهگیری
 *
 * @param string $trackingCode کد رهیگیری مرسوله
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای postType, sourcePostOffice, source, destination, senderName, receiverName, sourcePostalCode, destinationPostalCode, weight, totalAmount, details است
 */
function apiir_postal_tracking($trackingCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/PostalTracking', [
        'trackingCode' => $trackingCode
    ], $timeout);
}
