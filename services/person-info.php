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
 * مشخصات هویتی و وضعیت حیات از ثبت احوال با کد ملی و تاریخ تولد
 *
 * @param string $nationalCode کد ملی
 * @param string $birthDate    تاریخ تولد به فرمت : 1370/1/1
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای nationalCode, firstName, lastName, fatherName, gender, alive است
 */
function apiir_person_info($nationalCode, $birthDate, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/PersonInfo', [
        'nationalCode' => $nationalCode,
        'birthDate'    => $birthDate
    ], $timeout);
}
