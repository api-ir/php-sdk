<?php
/**
 * API.IR PHP SDK
 * احراز هویت شاهکار
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * تطبیق کد ملی یا شناسه ملی با شماره موبایل (رمزشده، حقیقی و حقوقی)
 *
 * @param string $nationalCode کد ملی یا شناسه ملی
 * @param string $mobile       موبایل با فرمت 09120001111
 * @param bool   $isCompany    حقوقی یا حقیقی
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data از نوع boolean است
 */
function apiir_shahkar($nationalCode, $mobile, $isCompany, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/Shahkar', [
        'nationalCode' => $nationalCode,
        'mobile'       => $mobile,
        'isCompany'    => (bool)$isCompany
    ], $timeout);
}
