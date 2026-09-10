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
 * نسخه‌ی پرو شاهکار با پایداری بالاتر برای سازمان‌ها
 *
 * @param string $nationalCode کد ملی یا شناسه ملی
 * @param string $mobile       موبایل با فرمت 09120001111
 * @param bool   $isCompany    حقوقی یا حقیقی
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data از نوع boolean است
 */
function apiir_shahkar_pro($nationalCode, $mobile, $isCompany, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/ShahkarPro', [
        'nationalCode' => $nationalCode,
        'mobile'       => $mobile,
        'isCompany'    => (bool)$isCompany
    ], $timeout);
}
