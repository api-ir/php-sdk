<?php
/**
 * API.IR PHP SDK
 * استعلام نمره منفی گواهینامه
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * نمره‌ی منفی و تعداد خلافی گواهینامه
 *
 * @param string $nationalCode  کد ملی
 * @param string $mobile        شماره موبایل
 * @param string $licenseNumber شماره گواهینامه
 * @param int    $timeout       مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای licenseNumber, negativeScore, offenseCount, rule است
 */
function apiir_driving_score($nationalCode, $mobile, $licenseNumber, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/DrivingScore', [
        'nationalCode'  => $nationalCode,
        'mobile'        => $mobile,
        'licenseNumber' => $licenseNumber
    ], $timeout);
}
