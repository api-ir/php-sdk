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
 * @param string $text      متن کوتاه برای تبدیل به صوت
 * @param bool   $male      صدای گوینده‌ی آقا true و خانم false
 * @param int    $ttsEngine موتور تبدیل؛ مقدارها در نکته آمده است
 * @param int    $timeout   مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']
 */
function apiir_text_to_speech($text, $male, $ttsEngine, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/TextToSpeech', [
        'text'      => (string)$text,
        'male'      => (bool)$male,
        'ttsEngine' => (int)$ttsEngine,
    ], $timeout);
}
