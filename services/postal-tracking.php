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
 * پیگیری وضعیت و رویدادهای مرسوله‌ی پستی با کد رهگیری
 *
 * @param string $trackingCode کد رهگیری مرسوله
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['details']
 */
function apiir_postal_tracking($trackingCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/PostalTracking', [
        'trackingCode' => (string)$trackingCode,
    ], $timeout);
}
