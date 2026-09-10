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
 * ارسال کد یک‌بارمصرف پیامکی با خط ۸ رقمی به همه‌ی شماره‌ها
 *
 * @param string $code     کد یا OTP
 * @param string $mobile   موبایل به فرمت 09121112222
 * @param int    $template کد=0 کد ورود=1 کد تایید=2 رمز=3 رمز ورود=4 و برای افزودن نام به انتها پیامک به پشتیبانی پیام دهید
 * @param int    $timeout  مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data از نوع boolean است
 */
function apiir_sms_otp($code, $mobile, $template = 1, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/SmsOTP', [
        'code'     => $code,
        'mobile'   => $mobile,
        'template' => (int)$template
    ], $timeout);
}
