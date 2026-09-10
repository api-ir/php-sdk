<?php
/**
 * API.IR PHP SDK
 * استعلام شخص حقوقی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * اطلاعات ثبتی شخص حقوقی با شناسه ملی
 *
 * @param string $nationalID شناسه ملی شرکت
 * @param int    $timeout    مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای companyType, name, nationalID, registerNumber, registerDate, active, address, postalCode, province, city, endDate است
 */
function apiir_company_info($nationalID, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/CompanyInfo', [
        'nationalID' => $nationalID
    ], $timeout);
}
