<?php
/**
 * API.IR PHP SDK
 * Echo
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * تست رایگان اتصال، کلید و ساختار پاسخ بدون کسر اعتبار
 *
 * @param string $name    نام شما؟
 * @param int    $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای greeting, job, quirks, tokenStatus است
 */
function apiir_echo($name, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/Sandbox/Echo', [
        'name' => $name
    ], $timeout);
}
