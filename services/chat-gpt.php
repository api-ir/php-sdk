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
 * دسترسی به GPT نسخه ۴ برای پردازش متن
 *
 * @param string     $command     نام دستور
 * @param string     $data        متن ورودی
 * @param float|null $temperature مقدار temperature مدل، عدد اعشاری
 * @param int        $timeout     مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']
 */
function apiir_chat_gpt($command, $data, $temperature = null, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/ChatGPT', [
        'command'     => (string)$command,
        'data'        => (string)$data,
        'temperature' => $temperature === null ? null : (float)$temperature,
    ], $timeout);
}
