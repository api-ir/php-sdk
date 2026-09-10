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
 * مشخصات هویتی به‌همراه تصویر کارت ملی (Base64) از ثبت احوال
 *
 * @param string $nationalCode کد ملی
 * @param string $birthDate    تاریخ تولد به فرمت : 1370/1/1
 * @param int    $timeout      مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۶۰ ثانیه (پاسخ حاوی تصویر کارت ملی به‌صورت Base64 است)
 * @return array خروجی data آبجکتی با فیلدهای nationalCode, firstName, lastName, fatherName, gender, alive, imageBase64 است
 */
function apiir_person_data($nationalCode, $birthDate, $timeout = 60)
{
    return apiir_request('https://s.api.ir/api/sw1/PersonData', [
        'nationalCode' => $nationalCode,
        'birthDate'    => $birthDate
    ], $timeout);
}
