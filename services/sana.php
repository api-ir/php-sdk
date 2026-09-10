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
 * استعلام ثبت‌نام در سامانه ثنا با کد یا شناسه ملی
 *
 * @param string $nationalCode کد ملی یا شناسه ملی
 * @param bool   $isCompany    حقوقی یا حقیقی
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data از نوع boolean است
 */
function apiir_sana($nationalCode, $isCompany, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/Sana', [
        'nationalCode' => $nationalCode,
        'isCompany'    => (bool)$isCompany
    ], $timeout);
}
