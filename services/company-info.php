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
 * استعلام اطلاعات ثبتی شخص حقوقی با شناسه ملی
 *
 * @param string $nationalID شناسه ملی شرکت
 * @param int    $timeout    مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['name']
 */
function apiir_company_info($nationalID, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/CompanyInfo', [
        'nationalID' => (string)$nationalID,
    ], $timeout);
}
