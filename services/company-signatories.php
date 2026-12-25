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
 * فهرست صاحبان حق امضای شرکت طبق روزنامه رسمی
 *
 * @param string $nationalID شناسه ملی شرکت
 * @param int    $timeout    مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['title']
 */
function apiir_company_signatories($nationalID, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/CompanySignatories', [
        'nationalID' => (string)$nationalID,
    ], $timeout);
}
