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
 * ارسال پیامک خدماتی با خط اختصاصی به لیستی از شماره‌ها
 *
 * @param string $message متن پیامک
 * @param array  $mobiles موبابل ها به صورت لیست
 * @param int    $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۶۰ ثانیه (ارسال گروهی به لیستی از شماره‌ها)
 * @return array خروجی data از نوع عدد صحیح است
 */
function apiir_send_sms($message, $mobiles, $timeout = 60)
{
    return apiir_request('https://s.api.ir/api/sw1/SendSms', [
        'message' => $message,
        'mobiles' => (array)$mobiles
    ], $timeout);
}
