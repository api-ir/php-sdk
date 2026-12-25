<?php
/**
 * API.IR PHP SDK
 * اعتبار سنجی ایمیل
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام صحت آدرس و فعال بودن یک ایمیل
 *
 * @param string $email   نشانی ایمیل
 * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array مقدار $result['data'] برابر true یعنی ایمیل معتبر است
 */
function apiir_check_email($email, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/CheckEmail', [
        'email' => (string)$email,
    ], $timeout);
}
