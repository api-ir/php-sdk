<?php
/**
 * API.IR PHP SDK
 * استعلام تعطیلی امروز
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * تعیین تعطیل بودن امروز با احتساب اختیاری آخر هفته
 *
 * @param bool $weekend تعطیلات آخر هفته هم لحاظ شود؟
 * @param int  $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data از نوع boolean است
 */
function apiir_is_holiday($weekend = true, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/IsHoliday', [
        'weekend' => (bool)$weekend
    ], $timeout);
}
