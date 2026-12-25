<?php
/**
 * API.IR PHP SDK
 * استعلام کارت و سند خودرو
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام وضعیت کارت خودرو و سند مالکیت
 *
 * @param string $nationalCode کد ملی
 * @param string $plateNumber  پلاک خودرو
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['cardIssuanceDate']
 */
function apiir_vehicle_document($nationalCode, $plateNumber, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/VehicleDocument', [
        'nationalCode' => (string)$nationalCode,
        'plateNumber'  => (string)$plateNumber,
    ], $timeout);
}
