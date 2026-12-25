<?php
/**
 * API.IR PHP SDK
 * استعلام پرونده ها مالیاتی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام پرونده‌های مالیاتی و وضعیت ثبت‌نام اشخاص حقیقی و حقوقی
 *
 * @param string $inquiryCode شماره ملی، شناسه ملی، شماره فراگیر، شماره رهگیری یا شماره اقتصادی
 * @param int    $timeout     مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['records']
 */
function apiir_tax_records($inquiryCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/TaxRecords', [
        'inquiryCode' => (string)$inquiryCode,
    ], $timeout);
}
