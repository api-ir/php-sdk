<?php
/**
 * API.IR PHP SDK
 * استعلام دارنده اینماد
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام وضعیت نماد اعتماد الکترونیکی یک دامنه
 *
 * @param string $domain  نام دامنه
 * @param int    $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data آبجکتی با فیلدهای domain, title, province, city, star, addDate, expDate است
 */
function apiir_enamad($domain, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/Enamad', [
        'domain' => $domain
    ], $timeout);
}
