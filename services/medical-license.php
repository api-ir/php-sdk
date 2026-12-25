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
 * استعلام اعتبار پروانه پزشکی
 *
 * @param string $medicalCode کد پیگیری مجوز
 * @param int    $timeout     مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['firstName']
 */
function apiir_medical_license($medicalCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/MedicalLicense', [
        'medicalCode' => (string)$medicalCode,
    ], $timeout);
}
