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
 * تعیین تعطیل بودن امروز برای اجرا یا توقف سرویس‌ها
 *
 * @param bool|null $weekend تعطیلات آخر هفته هم در نظر گرفته شود
 * @param int       $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array مقدار $result['data'] برابر true یعنی امروز تعطیل است
 */
function apiir_is_holiday($weekend = null, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/IsHoliday', [
        'weekend' => $weekend === null ? null : (bool)$weekend,
    ], $timeout);
}
