<?php
/**
 * API.IR PHP SDK
 * هسته؛ تنها فایلی که درخواست HTTP ارسال می‌کند
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/config.php';

// پیام پیش‌فرض خطا پیش از دریافت پاسخ سرور
define('APIIR_DEFAULT_MESSAGE', 'درخواست ناموفق بود.');

/**
 * ارسال درخواست به وب‌سرویس‌های api.ir
 *
 * @param string $url     آدرس کامل و ثابت سرویس
 * @param array  $data    بدنه‌ی درخواست
 * @param int    $timeout مقدار Timeout به ثانیه
 * @return array success / code / message / data
 */
function apiir_request($url, array $data = [], $timeout = APIIR_TIMEOUT)
{
    // ۱) نمونه‌ی خروجی — قبل از try ساخته می‌شود و در هر شرایطی همین برگردانده می‌شود
    $result = apiir_error(APIIR_DEFAULT_MESSAGE);

    try {
        // ۲) ارتباط با سرور
        // پارامترهای بدون مقدار حذف می‌شوند؛ (object) باعث می‌شود بدنه‌ی خالی {} باشد نه []
        $fields = array_filter($data, static fn($value) => $value !== null);

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_SSL_VERIFYHOST => APIIR_SSL_VERIFY ? 2 : 0,
            CURLOPT_SSL_VERIFYPEER => APIIR_SSL_VERIFY,
            CURLOPT_HTTPHEADER     => [
                'Accept: application/json',
                'Content-Type: application/json',
                'Authorization: Bearer ' . APIIR_TOKEN,
            ],
            CURLOPT_POSTFIELDS     => json_encode((object)$fields, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        ]);
        $response = curl_exec($ch);

        // خطای اتصال → استثنا → catch
        if ($response === false) {
            throw new RuntimeException(curl_error($ch));
        }

        // پاسخ سرور، با هر کد HTTP، با همان نام و مقدار OpenAPI برمی‌گردد
        // JSON نامعتبر یا خارج از قالب → استثنا → catch
        $envelope = json_decode($response, true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($envelope) || !array_key_exists('success', $envelope)) {
            throw new UnexpectedValueException('پاسخ سرور قالب استاندارد ندارد.');
        }

        // پر کردن result — آخرین دستور داخل try
        $result['success'] = $envelope['success'] === true;
        $result['code']    = (int)($envelope['code'] ?? 0);
        $result['message'] = $envelope['message'] ?? null;
        $result['data']    = $envelope['data'] ?? null;

    } catch (Throwable $e) {
        // ۳) هر خطایی (اتصال، Timeout، SSL، JSON نامعتبر) — فقط message پر می‌شود
        $result['message'] = $e->getMessage() !== '' ? $e->getMessage() : get_class($e);
    }

    // ۴) تنها نقطه‌ی بازگشت
    return $result;
}

/**
 * ساخت خروجی خطا با همان ساختار پاسخ موفق
 *
 * @param string $message متن خطا
 * @param int    $code    کد خطا
 * @return array success / code / message / data
 */
function apiir_error($message, $code = 0)
{
    return [
        'success' => false,
        'code'    => $code,
        'message' => $message,
        'data'    => null,
    ];
}
