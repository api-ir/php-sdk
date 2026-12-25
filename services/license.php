<?php
/**
 * API.IR PHP SDK
 * استعلام اعتبار مجوز شغلی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام اعتبار مجوز شغلی (پروانه کسب) با کد پیگیری
 *
 * @param string $trackingCode کد پیگیری مجوز
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['title']
 */
function apiir_license($trackingCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/License', [
        'trackingCode' => (string)$trackingCode,
    ], $timeout);
}
