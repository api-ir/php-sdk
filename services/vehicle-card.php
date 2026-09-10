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
 * وضعیت کارت و سند خودرو با کد ملی و پلاک
 *
 * @param string $nationalCode کد ملی
 * @param string $plateNumber  پلاک به فرمت : ایران 11 – 1111 ب 11
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای cardPostalBarcode, cardStatus, cardIssuanceDate, cardPrintDate, isSmart, cardType, documentStatus, documentIssuanceDate, documentPrintDate, documentType است
 */
function apiir_vehicle_card($nationalCode, $plateNumber, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/VehicleCard', [
        'nationalCode' => $nationalCode,
        'plateNumber'  => $plateNumber
    ], $timeout);
}
