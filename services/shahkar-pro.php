<?php
/**
 * API.IR PHP SDK
 * احراز هویت شاهکار Pro
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * نسخه Pro شاهکار با پایداری بالاتر، مناسب سازمان‌ها و کسب‌وکارهای بزرگ
 *
 * @param string $nationalCode کد ملی یا شناسه ملی
 * @param string $mobile       شماره موبایل با قالب 09120001111
 * @param bool   $isCompany    شخص حقوقی true و شخص حقیقی false
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array مقدار $result['data'] برابر true یعنی تطابق دارد
 */
function apiir_shahkar_pro($nationalCode, $mobile, $isCompany, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/ShahkarPro', [
        'nationalCode' => (string)$nationalCode,
        'mobile'       => (string)$mobile,
        'isCompany'    => (bool)$isCompany,
    ], $timeout);
}
