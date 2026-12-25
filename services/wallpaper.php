<?php
/**
 * API.IR PHP SDK
 * وب سرویس بگراند پویا برنامه
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * دریافت روزانه‌ی تصویر پس‌زمینه‌ی جدید برای نرم‌افزار یا سایت
 *
 * @param int $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']
 */
function apiir_wallpaper($timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/Wallpaper', [], $timeout);
}
