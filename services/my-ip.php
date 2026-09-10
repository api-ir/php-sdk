<?php
/**
 * API.IR PHP SDK
 * وب سرویس دریافت IP برنامه (کلاینت)
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * دریافت IP عمومی برنامه برای تنظیم محدودیت IP کلید
 *
 * @param int $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (استعلام سبک، از تنظیم سراسری APIIR_TIMEOUT)
 * @return array خروجی data از نوع رشته است
 */
function apiir_my_ip($timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/MyIP', [], $timeout);
}
