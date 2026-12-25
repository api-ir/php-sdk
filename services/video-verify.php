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
 * احراز هویت بایومتریک ویدئویی با تطبیق چهره، زنده‌سنجی و گفتار
 *
 * @param string   $nationalCode      کد ملی
 * @param string   $birthDate         تاریخ تولد شمسی با قالب 1370/1/1
 * @param string   $serialNumber      سریال پشت کارت ملی یا کد رهگیری رسید آن؛ دست‌کم ۵ نویسه
 * @param string   $videoBase64       ویدئوی سلفی با قالب Base64، حداکثر ۵ مگابایت
 * @param string   $speechText        متنی که کاربر هنگام ضبط ویدئو می‌خواند؛ دست‌کم ۱۰ نویسه
 * @param int|null $matchingThreshold حد آستانه‌ی تطبیق چهره
 * @param int|null $livenessThreshold حد آستانه‌ی زنده‌سنجی
 * @param int|null $speechThreshold   حد آستانه‌ی تطبیق گفتار
 * @param int      $timeout           مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['isPassed']
 */
function apiir_video_verify($nationalCode, $birthDate, $serialNumber, $videoBase64, $speechText, $matchingThreshold = null, $livenessThreshold = null, $speechThreshold = null, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/VideoVerify', [
        'nationalCode'      => (string)$nationalCode,
        'birthDate'         => (string)$birthDate,
        'serialNumber'      => (string)$serialNumber,
        'videoBase64'       => (string)$videoBase64,
        'speechText'        => (string)$speechText,
        'matchingThreshold' => $matchingThreshold === null ? null : (int)$matchingThreshold,
        'livenessThreshold' => $livenessThreshold === null ? null : (int)$livenessThreshold,
        'speechThreshold'   => $speechThreshold === null ? null : (int)$speechThreshold,
    ], $timeout);
}
