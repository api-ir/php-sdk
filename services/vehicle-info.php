<?php
/**
 * API.IR PHP SDK
 * استعلام مشخصات و مدل خودرو
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * شماره موتور، شاسی، VIN و مدل خودرو با کد ملی و پلاک
 *
 * @param string $nationalCode کد ملی
 * @param string $plateNumber  پلاک به فرمت : ایران 11 – 1111 ب 11
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای name, engineNumber, chassisNumber, vin, model است
 */
function apiir_vehicle_info($nationalCode, $plateNumber, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/VehicleInfo', [
        'nationalCode' => $nationalCode,
        'plateNumber'  => $plateNumber
    ], $timeout);
}
