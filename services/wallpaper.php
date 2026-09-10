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
 * دریافت تصویر پس‌زمینه‌ی روزانه از سراسر جهان
 *
 * @param int $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۶۰ ثانیه (پاسخ حاوی تصویر است)
 * @return array خروجی data از نوع رشته است
 */
function apiir_wallpaper($timeout = 60)
{
    return apiir_request('https://s.api.ir/api/sw1/Wallpaper', [], $timeout);
}
