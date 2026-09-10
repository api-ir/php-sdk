<?php
/**
 * API.IR PHP SDK
 * استعلام اعضای هیئت مدیره
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * فهرست اعضای هیئت مدیره و سهامداران شرکت
 *
 * @param string $nationalID شناسه ملی شرکت
 * @param int    $timeout    مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای boardMembers, shareHolders است
 */
function apiir_company_members($nationalID, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/CompanyMembers', [
        'nationalID' => $nationalID
    ], $timeout);
}
