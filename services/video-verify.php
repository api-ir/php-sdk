<?php
/**
 * API.IR PHP SDK
 * احراز ویدئویی بایومتریک
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * احراز هویت بایومتریک ویدئویی با زنده‌سنجی و تطبیق گفتار
 *
 * @param string $nationalCode      کد ملی
 * @param string $birthDate         تاریخ تولد به فرمت : 1370/1/1
 * @param string $serialNumber      سریال پشت کارت ملی یا رهیگیری رسید کارت ملی
 * @param string $videoBase64       ویدئوی سلفی کاربر به صورت بیس64 و حداکثر 5مگابایت
 * @param string $speechText        متنی تصادفی که فرد در زمان ضبط می خواند و از متد VideoSpeechText دریافت کنید
 * @param int    $matchingThreshold حد آستانه تطبیق چهره
 * @param int    $livenessThreshold حد آستانه زنده سنجی
 * @param int    $speechThreshold   حد آستانه تطبیق گفتار
 * @param int    $timeout           مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۱۲۰ ثانیه (ارسال ویدئوی Base64 تا ۵ مگابایت و پردازش بایومتریک زمان‌بر)
 * @return array خروجی data آبجکتی با فیلدهای matchingScore, isMatch, livenessScore, isLiveness, speechScore, isSpeechMatched, isPassed است
 */
function apiir_video_verify($nationalCode, $birthDate, $serialNumber, $videoBase64, $speechText, $matchingThreshold = 80, $livenessThreshold = 80, $speechThreshold = 50, $timeout = 120)
{
    return apiir_request('https://s.api.ir/api/sw1/VideoVerify', [
        'nationalCode'      => $nationalCode,
        'birthDate'         => $birthDate,
        'serialNumber'      => $serialNumber,
        'videoBase64'       => $videoBase64,
        'speechText'        => $speechText,
        'matchingThreshold' => (int)$matchingThreshold,
        'livenessThreshold' => (int)$livenessThreshold,
        'speechThreshold'   => (int)$speechThreshold
    ], $timeout);
}
