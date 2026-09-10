<?php
/**
 * API.IR PHP SDK
 * هسته — تنها فایلی که درخواست HTTP ارسال می‌کند
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

require_once __DIR__ . '/config.php';

// پیام پیش‌فرض خطا وقتی سرویس پیامی نداده باشد
define('APIIR_DEFAULT_MESSAGE', 'درخواست ناموفق بود.');

/**
 * ارسال درخواست به وب‌سرویس‌های api.ir
 *
 * @param string $url     آدرس کامل و ثابت سرویس
 * @param array  $data    بدنه‌ی درخواست
 * @param int    $timeout مهلت پاسخ به ثانیه — از سرویس می‌آید (پیش‌فرض همان سرویس یا مقدار کاربر)
 * @return array success / code / message / data
 */
function apiir_request($url, array $data = [], $timeout = APIIR_TIMEOUT)
{
    // ۱) نمونه‌ی خروجی — قبل از try ساخته می‌شود و در هر شرایطی همین برگردانده می‌شود
    $result = apiir_error(APIIR_DEFAULT_MESSAGE);

    try {
        // ۲) ارتباط با سرور
        // بدنه‌ی خالی باید به‌صورت {} ارسال شود نه []؛ بنابراین آرایه‌ی خالی به آبجکت تبدیل می‌شود
        $body = count($data) === 0 ? new stdClass() : $data;

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($body, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json',
                'Authorization: Bearer ' . APIIR_TOKEN
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => (int)$timeout,
            CURLOPT_SSL_VERIFYHOST => APIIR_SSL_VERIFY ? 2 : 0,
            CURLOPT_SSL_VERIFYPEER => APIIR_SSL_VERIFY
        ]);

        $response  = curl_exec($ch);
        $curlError = curl_error($ch);

        curl_close($ch);

        // خطای اتصال → استثنا → catch
        if ($response === false || $curlError !== '') {
            throw new RuntimeException($curlError !== '' ? $curlError : 'ارتباط با سرور برقرار نشد.');
        }

        // پاسخ سرور، با هر کد HTTP، به قالب استاندارد تبدیل می‌شود
        // JSON نامعتبر یا خارج از قالب → استثنا → catch
        $envelope = json_decode($response, true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($envelope)) {
            throw new UnexpectedValueException('پاسخ سرور قالب استاندارد ندارد.');
        }

        $success = isset($envelope['success']) && $envelope['success'] === true;
        $code    = isset($envelope['code']) ? (int)$envelope['code'] : 0;
        $data    = isset($envelope['data']) ? $envelope['data'] : null;
        $message = isset($envelope['message']) && $envelope['message'] !== '' ? (string)$envelope['message'] : null;

        // کاربر هرگز نباید خطای بی‌پیام ببیند
        if (!$success && $message === null) {
            $message = APIIR_DEFAULT_MESSAGE;
        }

        // پر کردن result — آخرین دستور داخل try
        $result['success'] = $success;
        $result['code']    = $code;
        $result['message'] = $message;
        $result['data']    = $data;

    } catch (Throwable $e) {
        // ۳) هر خطایی (اتصال، مهلت پاسخ، SSL، JSON نامعتبر) — فقط message پر می‌شود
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
        'success'  => false,
        'code'     => $code,
        'message'  => $message,
        'data'     => null,
    ];
}
