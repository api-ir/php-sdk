<?php
/**
 * API.IR PHP SDK
 * احراز مالکیت و مشخصات و مدل خودرو
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام مدل، سیستم، کاربری و رنگ خودرو با کد یک‌بارمصرف مالک
 *
 * @param string $nationalCode کد ملی
 * @param string $otpCode      کد یک‌بارمصرفی که VehicleInfoOtp برای مالک فرستاده است
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['model']
 */
function apiir_vehicle_info($nationalCode, $otpCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/VehicleInfo', [
        'nationalCode' => (string)$nationalCode,
        'otpCode'      => (string)$otpCode,
    ], $timeout);
}
