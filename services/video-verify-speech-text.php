<?php
/**
 * API.IR PHP SDK
 * دریافت متن تصادفی ورودی احراز ویدئویی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * تولید متن تصادفی برای خواندن در احراز ویدئویی
 *
 * @param int $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data از نوع رشته است
 */
function apiir_video_verify_speech_text($timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/VideoVerifySpeechText', [], $timeout);
}
