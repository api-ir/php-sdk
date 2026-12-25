<?php
/**
 * API.IR PHP SDK
 * استعلام نمره منفی گواهینامه
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام نمره منفی گواهینامه و اجازه‌ی رانندگی
 *
 * @param string $nationalCode  کد ملی
 * @param string $mobile        شماره موبایل با قالب 09120001111
 * @param string $licenseNumber شماره گواهینامه
 * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['licenseNumber']
 */
function apiir_driving_score($nationalCode, $mobile, $licenseNumber, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/DrivingScore', [
        'nationalCode'  => (string)$nationalCode,
        'mobile'        => (string)$mobile,
        'licenseNumber' => (string)$licenseNumber,
    ], $timeout);
}
