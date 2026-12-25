<?php
/**
 * API.IR PHP SDK
 * استعلام سامانه ثنا
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام داشتن یا نداشتن شماره ثنا برای شخص حقیقی یا حقوقی
 *
 * @param string $nationalCode کد ملی یا شناسه ملی
 * @param bool   $isCompany    شخص حقوقی true و شخص حقیقی false
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array مقدار $result['data'] برابر true یعنی ثبت‌نام ثنا دارد
 */
function apiir_sana($nationalCode, $isCompany, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/Sana', [
        'nationalCode' => (string)$nationalCode,
        'isCompany'    => (bool)$isCompany,
    ], $timeout);
}
