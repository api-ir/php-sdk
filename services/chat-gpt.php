<?php
/**
 * API.IR PHP SDK
 * وب سرویس Chat GPT
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * پردازش متن با مدل GPT نسخه ۴
 *
 * @param string $command     نمونه: GenerateSummary
 * @param string $data        نمونه: متن نمونه برای پردازش
 * @param float  $temperature نمونه: 1
 * @param int    $timeout     مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۱۲۰ ثانیه (تولید متن با هوش مصنوعی زمان‌بر است)
 * @return array خروجی data از نوع رشته است
 */
function apiir_chat_gpt($command, $data, $temperature = 1.0, $timeout = 120)
{
    return apiir_request('https://s.api.ir/api/sw1/ChatGPT', [
        'command'     => $command,
        'data'        => $data,
        'temperature' => (float)$temperature
    ], $timeout);
}
