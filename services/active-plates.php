<?php
/**
 * API.IR PHP SDK
 * استعلام پلاک های فعال
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * فهرست پلاک‌های فعال فرد با وضعیت فک و تاریخ
 *
 * @param string $nationalCode کد ملی
 * @param string $mobile       شماره موبایل با قالب 09120001111
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array فهرست نتیجه در $result['data']
 */
function apiir_active_plates($nationalCode, $mobile, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/ActivePlates', [
        'nationalCode' => (string)$nationalCode,
        'mobile'       => (string)$mobile,
    ], $timeout);
}
