<?php
/**
 * API.IR PHP SDK
 * استعلام مشخصات هویتی 2
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام مشخصات هویتی و زنده بودن به‌همراه عکس کارت ملی
 *
 * @param string $nationalCode کد ملی
 * @param string $birthDate    تاریخ تولد شمسی با قالب 1370/1/1
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['firstName']
 */
function apiir_person_data($nationalCode, $birthDate, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/PersonData', [
        'nationalCode' => (string)$nationalCode,
        'birthDate'    => (string)$birthDate,
    ], $timeout);
}
