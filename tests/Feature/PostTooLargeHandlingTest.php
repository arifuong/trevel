<?php

namespace Tests\Feature;

use Tests\TestCase;

class PostTooLargeHandlingTest extends TestCase
{
    private function oversizedContentLength(): int
    {
        $configured = trim((string) ini_get('post_max_size'));
        $bytes = 0;
        if ($configured !== '') {
            $unit = strtoupper(substr($configured, -1));
            $bytes = match ($unit) {
                'G' => (int) $configured * 1024 ** 3,
                'M' => (int) $configured * 1024 ** 2,
                'K' => (int) $configured * 1024,
                default => (int) $configured,
            };
        }

        return max($bytes, 1024 * 1024 * 1024) + 1024;
    }

    public function test_post_too_large_redirects_back_to_form_with_clear_message(): void
    {
        $response = $this->from('/login')
            ->withServerVariables(['CONTENT_LENGTH' => $this->oversizedContentLength()])
            ->post('/login', ['email' => 'jamaah@example.test']);

        $response->assertStatus(302);
        $response->assertRedirect('/login');
        $response->assertSessionHas('error');
        $response->assertSessionHasErrors('upload');

        $message = session('error');
        $this->assertIsString($message);
        $this->assertStringContainsString('terlalu besar', $message);
        $this->assertStringContainsString('kirim ulang formulir', $message);

        $uploadError = session('errors')->first('upload');
        $this->assertSame($message, $uploadError);

        $this->assertTrue(
            collect($response->headers->getCookies())
                ->contains(fn ($cookie) => $cookie->getName() === config('session.cookie')),
            'Redirect harus membawa cookie sesi agar pesan error terlihat di form.'
        );
    }

    public function test_post_too_large_returns_json_413_for_json_requests(): void
    {
        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->withServerVariables(['CONTENT_LENGTH' => $this->oversizedContentLength()])
            ->post('/login', ['email' => 'jamaah@example.test']);

        $response->assertStatus(413);
        $response->assertJsonStructure(['message']);
        $this->assertStringContainsString('terlalu besar', $response->json('message'));
    }
}
