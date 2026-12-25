<?php
/**
 * API.IR PHP SDK
 * ارسال پیامک خدماتی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * ارسال انواع پیامک با خط اختصاصی و خدماتی به فهرستی از شماره‌ها
 *
 * @param string $message متن پیامک
 * @param array  $mobiles فهرست شماره‌های موبایل
 * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']
 */
function apiir_send_sms($message, $mobiles, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/SendSms', [
        'message' => (string)$message,
        'mobiles' => $mobiles,
    ], $timeout);
}
