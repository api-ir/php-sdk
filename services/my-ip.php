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
 * دریافت IP برنامه برای بررسی اتصال و تنظیم محدودیت IP کلیدها
 *
 * @param int $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']
 */
function apiir_my_ip($timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/MyIP', [], $timeout);
}
