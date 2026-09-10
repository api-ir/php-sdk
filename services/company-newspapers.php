<?php
/**
 * API.IR PHP SDK
 * استعلام اگهی های روزنامه رسمی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * فهرست آگهی‌های روزنامه رسمی شرکت
 *
 * @param string $nationalID شناسه ملی شرکت
 * @param int    $timeout    مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آرایه‌ای از آبجکت با فیلدهای newsID, title, nationalID, description, capital, publicationDate, number, city, page, letterDate, letterNumber است
 */
function apiir_company_newspapers($nationalID, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/CompanyNewspapers', [
        'nationalID' => $nationalID
    ], $timeout);
}
