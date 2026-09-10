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
 * تاریخچه‌ی نصب و فک پلاک با کد ملی و شماره پلاک
 *
 * @param string $nationalCode کد ملی
 * @param string $plateNumber  پلاک به فرمت : ایران 11 – 1111 ب 11
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای plateHistory, description, serialNumber است
 */
function apiir_plate_history($nationalCode, $plateNumber, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/PlateHistory', [
        'nationalCode' => $nationalCode,
        'plateNumber'  => $plateNumber
    ], $timeout);
}
