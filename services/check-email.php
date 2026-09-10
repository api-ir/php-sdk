<?php
/**
 * API.IR PHP SDK
 * اعتبار سنجی ایمیل
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * بررسی صحت آدرس و فعال بودن ایمیل
 *
 * @param string $email   ایمیل
 * @param int    $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data از نوع boolean است
 */
function apiir_check_email($email, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/CheckEmail', [
        'email' => $email
    ], $timeout);
}
