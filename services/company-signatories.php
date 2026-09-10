<?php
/**
 * API.IR PHP SDK
 * استعلام صاحبین حق امضا شرکت‌ها
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * صاحبان حق امضای شرکت طبق روزنامه رسمی
 *
 * @param string $nationalID شناسه ملی شرکت
 * @param int    $timeout    مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای allowedTopics, signholders, signatureFullText, newspaperDate, newsletterDate, title, boardMembers است
 */
function apiir_company_signatories($nationalID, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/CompanySignatories', [
        'nationalID' => $nationalID
    ], $timeout);
}
