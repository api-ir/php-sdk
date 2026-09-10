<?php
/**
 * API.IR PHP SDK
 * نمونه استفاده — تنها فایلی که echo و exit در آن مجاز است
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/services/shahkar.php';

$result = apiir_shahkar('0010007700', '09121001000', false);

if (!$result['success']) {
    echo "❌ " . htmlspecialchars($result['message']) . " (code: " . $result['code'] . ")";
    exit;
}

echo $result['data'] === true
    ? "✅ تطابق شماره موبایل با کد ملی تایید شد."
    : "❌ شماره موبایل با کد ملی تطابق ندارد.";
