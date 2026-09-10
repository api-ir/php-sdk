<?php
/**
 * API.IR PHP SDK
 * وب سرویس تماس تلفنی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * برقراری تماس تلفنی با پیام صوتی به لیستی از شماره‌ها
 *
 * @param string $voiceID شناسه فایل صوتی
 * @param array  $numbers لیستی از شماره موبایل ها یا تلفن های ثابت
 * @param int    $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۶۰ ثانیه (ارسال گروهی به لیستی از شماره‌ها)
 * @return array خروجی data از نوع boolean است
 */
function apiir_call($voiceID, $numbers, $timeout = 60)
{
    return apiir_request('https://s.api.ir/api/sw1/Call', [
        'voiceID' => $voiceID,
        'numbers' => (array)$numbers
    ], $timeout);
}
