<?php
/**
 * API.IR PHP SDK
 * نمونه‌ی استفاده؛ تست اتصال و کلید با سرویس رایگان Echo
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/services/echo.php';

// این سرویس هزینه ندارد
$result = apiir_echo('علی');

if (!$result['success']) {
    echo 'اتصال برقرار نشد: ' . htmlspecialchars($result['message']) . ' (code: ' . $result['code'] . ')';
    exit;
}

// سرویس Echo با کلید نامعتبر هم موفق است؛ درستی کلید در tokenStatus می‌آید
if ($result['data']['tokenStatus'] !== true) {
    echo 'اتصال برقرار است؛ کلید خود را در config.php تنظیم کنید.';
    exit;
}

echo 'اتصال و کلید درست است: ' . htmlspecialchars($result['data']['greeting']);
