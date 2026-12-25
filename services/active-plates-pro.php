<?php
/**
 * API.IR PHP SDK
 * استعلام پلاک های فعال پرو
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * فهرست پلاک‌های فعال فرد فقط با کد ملی، همراه با محل شماره‌گذاری
 *
 * @param string $nationalCode کد ملی
 * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array فهرست نتیجه در $result['data']
 */
function apiir_active_plates_pro($nationalCode, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/ActivePlatesPro', [
        'nationalCode' => (string)$nationalCode,
    ], $timeout);
}
