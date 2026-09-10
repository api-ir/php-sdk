<?php
/**
 * API.IR PHP SDK
 * استعلام خدمت سربازی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * وضعیت نظام وظیفه با کد ملی و تاریخ تولد
 *
 * @param string $nationalCode کد ملی شخص جهت استعلام وضعیت نظام وظیفه
 * @param string $birthDate    تاریخ تولد شخص به فرمت yyyy/mm/dd
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای isAllowed است
 */
function apiir_military_status($nationalCode, $birthDate, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/MilitaryStatus', [
        'nationalCode' => $nationalCode,
        'birthDate'    => $birthDate
    ], $timeout);
}
