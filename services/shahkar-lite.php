<?php
/**
 * API.IR PHP SDK
 * احراز هویت شاهکار Lite
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * نسخه Lite شاهکار؛ تطبیق کد ملی با موبایل، مناسب کسب‌وکارهای کوچک
 *
 * @param string $nationalCode کد ملی
 * @param string $mobile       شماره موبایل با قالب 09120001111
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array مقدار $result['data'] برابر true یعنی تطابق دارد
 */
function apiir_shahkar_lite($nationalCode, $mobile, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/ShahkarLite', [
        'nationalCode' => (string)$nationalCode,
        'mobile'       => (string)$mobile,
    ], $timeout);
}
