<?php
/**
 * API.IR PHP SDK
 * استعلام وضعیت اتباع
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام اعتبار کارت اتباع از مراجع انتظامی
 *
 * @param string $code     کد تبعه، متناسب با codeType
 * @param int    $codeType نوع کد؛ مقدارها در نکته آمده است
 * @param int    $timeout  مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['firstName']
 */
function apiir_nationality_status($code, $codeType, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/NationalityStatus', [
        'code'     => (string)$code,
        'codeType' => (int)$codeType,
    ], $timeout);
}
