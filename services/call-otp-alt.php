<?php
/**
 * API.IR PHP SDK
 * وب سرویس OTP تلفنی alt
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * اعلام کد یک‌بارمصرف با تماس تلفنی روی شبکه‌ی مجزا، پشتیبان CallOTP
 *
 * @param string $code    کد یک‌بارمصرف
 * @param string $number  شماره موبایل یا تلفن ثابت
 * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array مقدار $result['data'] برابر true یعنی تماس ثبت شد
 */
function apiir_call_otp_alt($code, $number, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/CallOTPalt', [
        'code'   => (string)$code,
        'number' => (string)$number,
    ], $timeout);
}
