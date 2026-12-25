<?php
/**
 * API.IR PHP SDK
 * استعلام مشخصات هویتی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام مشخصات هویتی و زنده بودن فرد با کد ملی و تاریخ تولد
 *
 * @param string $nationalCode کد ملی
 * @param string $birthDate    تاریخ تولد شمسی با قالب 1370/1/1
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['firstName']
 */
function apiir_person_info($nationalCode, $birthDate, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/PersonInfo', [
        'nationalCode' => (string)$nationalCode,
        'birthDate'    => (string)$birthDate,
    ], $timeout);
}
