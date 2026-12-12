<?php

namespace Tests\Feature;

use Tests\TestCase;

class PostTooLargeHandlingTest extends TestCase
{
    private function oversizedContentLength(): int
    {
        return 1024 * 1024 * 1024;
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
