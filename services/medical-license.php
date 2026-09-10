<?php
/**
 * API.IR PHP SDK
 * استعلام اعتبار پروانه پزشکی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * اعتبار پروانه‌ی پزشکی با کد نظام پزشکی
 *
 * @param string $medicalCode کد پیگیری مجوز
 * @param int    $timeout     مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای firstName, lastName, medicalCode, degree, city, membershipType, licenses است
 */
function apiir_medical_license($medicalCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/MedicalLicense', [
        'medicalCode' => $medicalCode
    ], $timeout);
}
