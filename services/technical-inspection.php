<?php
/**
 * API.IR PHP SDK
 * وب سرویس معاینه فنی خودرو
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/../core.php';

/**
 * استعلام معاینه فنی خودرو یا موتورسیکلت و تاریخ انقضای آن
 *
 * @param string $plateNumber پلاک خودرو یا موتورسیکلت
 * @param int    $timeout     مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
 * @return array نتیجه در $result['data']، مثل $result['data']['statusDescription']
 */
function apiir_technical_inspection($plateNumber, $timeout = APIIR_TIMEOUT)
{
    return apiir_request('https://s.api.ir/api/sw1/TechnicalInspection', [
        'plateNumber' => (string)$plateNumber,
    ], $timeout);
}
