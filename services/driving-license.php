<?php
/**
 * API.IR PHP SDK
 * استعلام گواهینامه رانندگی جدید
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام اعتبار گواهینامه رانندگی (نسخه جدید)
 *
 * @param string $nationalCode کد ملی یا شناسه ملی
 * @param string $mobile       شماره موبایل با قالب 09120001111
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['licenses']
 */
function apiir_driving_license($nationalCode, $mobile, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/DrivingLicense', [
        'nationalCode' => (string)$nationalCode,
        'mobile'       => (string)$mobile,
    ], $timeout);
}
