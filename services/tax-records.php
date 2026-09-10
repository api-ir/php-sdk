<?php
/**
 * API.IR PHP SDK
 * استعلام پرونده ها مالیاتی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * پرونده‌های مالیاتی و وضعیت ثبت‌نام اشخاص حقیقی و حقوقی
 *
 * @param string $inquiryCode شماره ملی حقیقی/ شناسه ملی حقوقی/ شماره فراگیر/ شماره رهگیری/ شماره اقتصادی
 * @param int    $timeout     مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای records است
 */
function apiir_tax_records($inquiryCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/TaxRecords', [
        'inquiryCode' => $inquiryCode
    ], $timeout);
}
