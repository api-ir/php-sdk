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
 * اعتبار کارت اتباع با کد و نوع کد
 *
 * @param string $code     کد
 * @param int    $codeType کد شناسایی تبعه=1 فیدا=2 شناسه فراگیر ناجا=3 کد یکتا=4
 * @param int    $timeout  مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای id, uniqeCode, fidaCode, birthDate, birthDatePersian, firstName, lastName, fatherName, grandFatherName, gender, provinceID, province, nationalityID, nationalityName, status, familyID, exit, identityCode, relative, education, isActive, deleteAt است
 */
function apiir_nationality_status($code, $codeType, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/NationalityStatus', [
        'code'     => $code,
        'codeType' => (int)$codeType
    ], $timeout);
}
