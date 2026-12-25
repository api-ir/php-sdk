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
 * استعلام آگهی‌های منتشرشده‌ی شرکت در روزنامه‌های رسمی
 *
 * @param string $nationalID شناسه ملی شرکت
 * @param int    $timeout    مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array فهرست نتیجه در $result['data']
 */
function apiir_company_newspapers($nationalID, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/CompanyNewspapers', [
        'nationalID' => (string)$nationalID,
    ], $timeout);
}
