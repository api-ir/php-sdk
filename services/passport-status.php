<?php
/**
 * API.IR PHP SDK
 * استعلام وضعیت پاسپورت
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام اعتبار و وضعیت گذرنامه‌ی فرد
 *
 * @param string $nationalCode کد ملی
 * @param string $mobile       شماره موبایل با قالب 09120001111
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['passportStatus']
 */
function apiir_passport_status($nationalCode, $mobile, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/PassportStatus', [
        'nationalCode' => (string)$nationalCode,
        'mobile'       => (string)$mobile,
    ], $timeout);
}
