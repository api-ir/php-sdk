<?php
/**
 * API.IR PHP SDK
 * تبدیل متن به صوت با هوش مصنوعی بومی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * تبدیل متن کوتاه به صوت با هوش مصنوعی بومی
 *
 * @param string $text      متن پیام
 * @param bool   $male      صدای گوینده آقا باشد یا خیر؟
 * @param int    $ttsEngine موتور هوشمند=1 موتور با هوش مصنوعی بومی=2 هوش مصنوعی خارجی=3
 * @param int    $timeout   مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۱۲۰ ثانیه (تولید صوت با هوش مصنوعی زمان‌بر است)
 * @return array خروجی data از نوع رشته است
 */
function apiir_text_to_speech($text, $male, $ttsEngine, $timeout = 120)
{
    return apiir_request('https://s.api.ir/api/sw1/TextToSpeech', [
        'text'      => $text,
        'male'      => (bool)$male,
        'ttsEngine' => (int)$ttsEngine
    ], $timeout);
}
