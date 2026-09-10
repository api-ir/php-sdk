<?php
/**
 * API.IR PHP SDK
 * وب سرویس استعلام خلافی خودرو
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * فهرست و مبلغ خلافی‌های خودرو
 *
 * @param string $nationalCode نمونه: 0010007700
 * @param string $mobile       نمونه: 09120001111
 * @param string $plateNumber  پلاک به فرمت : ایران 11 – 1111 ب 11
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای violations, totalAmount, count است
 */
function apiir_vehicle_violation($nationalCode, $mobile, $plateNumber, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/VehicleViolation', [
        'nationalCode' => $nationalCode,
        'mobile'       => $mobile,
        'plateNumber'  => $plateNumber
    ], $timeout);
}
