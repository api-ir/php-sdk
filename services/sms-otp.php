<?php
/**
 * API.IR PHP SDK
 * وب سرویس OTP پیامکی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * ارسال کد یا رمز یک‌بارمصرف پیامکی به تمامی شماره‌ها
 *
 * @param string   $code     کد یا رمز
 * @param string   $mobile   شماره موبایل با قالب 09120001111
 * @param int|null $template قالب پیامک؛ مقدارها در نکته آمده است
 * @param int      $timeout  مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array مقدار $result['data'] برابر true یعنی ارسال شد
 */
function apiir_sms_otp($code, $mobile, $template = null, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/SmsOTP', [
        'code'     => (string)$code,
        'mobile'   => (string)$mobile,
        'template' => $template === null ? null : (int)$template,
    ], $timeout);
}
