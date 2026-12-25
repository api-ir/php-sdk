<?php
/**
 * API.IR PHP SDK
 * استعلام تاریخچه پلاک
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * تاریخچه‌ی پلاک، مدل خودرو و تاریخ نصب و فک
 *
 * @param string $nationalCode کد ملی
 * @param string $plateNumber  پلاک خودرو
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['plateHistory']
 */
function apiir_plate_history($nationalCode, $plateNumber, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/PlateHistory', [
        'nationalCode' => (string)$nationalCode,
        'plateNumber'  => (string)$plateNumber,
    ], $timeout);
}
