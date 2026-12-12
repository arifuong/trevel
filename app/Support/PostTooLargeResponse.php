<?php

namespace App\Support;

use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;
use Symfony\Component\HttpFoundation\Response;

/**
 * Builds the friendly response for a PHP post_max_size overflow.
 *
 * ValidatePostSize throws before the web middleware group has started the
 * session, so this class starts the cookie/session middleware itself before
 * flashing the error back to the form.
 */
class PostTooLargeResponse
{
    public static function make(Request $request): Response
    {
        $message = self::message();

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 413);
        }

        $redirect = fn () => redirect()
            ->back(fallback: url('/'))
            ->with('error', $message)
            ->withErrors(['upload' => $message]);

        if ($request->hasSession()) {
            return $redirect();
        }

        $response = null;

        app(EncryptCookies::class)->handle($request, function (Request $request) use (&$response, $redirect) {
            app(StartSession::class)->handle($request, function () use (&$response, $redirect) {
                return $response = $redirect();
            });

            return $response;
        });

        return $response ?? $redirect();
    }

    private static function message(): string
    {
        $limit = self::postMaxSize();
        $limitText = $limit > 0
            ? ' (batas server ' . self::formatMegabytes($limit) . ' MB per formulir)'
            : '';

        return 'Ukuran file atau data yang dikirim terlalu besar' . $limitText . '. '
            . 'Kompres atau pilih file yang lebih kecil, lalu kirim ulang formulir. '
            . 'Jika mengunggah beberapa dokumen, coba kirim satu per satu.';
    }

    private static function postMaxSize(): int
    {
        $value = trim((string) ini_get('post_max_size'));

        if ($value === '') {
            return 0;
        }

        if (is_numeric($value)) {
            return (int) $value;
        }

        $unit = strtoupper(substr($value, -1));
        $number = (int) $value;

        return match ($unit) {
            'K' => $number * 1024,
            'M' => $number * 1024 ** 2,
            'G' => $number * 1024 ** 3,
            default => $number,
        };
    }

    private static function formatMegabytes(int $bytes): string
    {
        return rtrim(rtrim(number_format($bytes / 1024 ** 2, 2, ',', '.'), '0'), ',');
    }
}
