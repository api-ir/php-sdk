<?php
/**
 * API.IR PHP SDK
 * استعلام خدمت سربازی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام وضعیت نظام وظیفه با کد ملی و تاریخ تولد
 *
 * @param string $nationalCode کد ملی
 * @param string $birthDate    تاریخ تولد شمسی با قالب 1370/05/20
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['isAllowed']
 */
function apiir_military_status($nationalCode, $birthDate, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/MilitaryStatus', [
        'nationalCode' => (string)$nationalCode,
        'birthDate'    => (string)$birthDate,
    ], $timeout);
}
