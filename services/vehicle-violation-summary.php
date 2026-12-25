<?php
/**
 * API.IR PHP SDK
 * وب سرویس استعلام جمعی خلافی خودرو
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام جمع خلافی‌های خودرو با شناسه قبض و پرداخت
 *
 * @param string $nationalCode کد ملی
 * @param string $mobile       شماره موبایل با قالب 09120001111
 * @param string $plateNumber  پلاک خودرو
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['warningPrice']
 */
function apiir_vehicle_violation_summary($nationalCode, $mobile, $plateNumber, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/VehicleViolationSummary', [
        'nationalCode' => (string)$nationalCode,
        'mobile'       => (string)$mobile,
        'plateNumber'  => (string)$plateNumber,
    ], $timeout);
}
