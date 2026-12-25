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
 * فهرست اعضای هیئت مدیره و سهامداران شرکت با سمت‌ها
 *
 * @param string $nationalID شناسه ملی شرکت
 * @param int    $timeout    مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['boardMembers']
 */
function apiir_company_members($nationalID, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/CompanyMembers', [
        'nationalID' => (string)$nationalID,
    ], $timeout);
}
