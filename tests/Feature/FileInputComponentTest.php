<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class FileInputComponentTest extends TestCase
{
    public function test_shared_file_input_preserves_native_form_attributes_and_shows_file_guidance(): void
    {
        $html = Blade::render('<x-file-input max-size-kb="5120" label="Pilih Foto" name="photos[]" accept="image/*" multiple required />');

        $this->assertStringContainsString('type="file"', $html);
        $this->assertStringContainsString('name="photos[]"', $html);
        $this->assertStringContainsString('accept="image/*"', $html);
        $this->assertStringContainsString('multiple', $html);
        $this->assertStringContainsString('required', $html);
        $this->assertStringContainsString('Pilih Foto', $html);
        $this->assertStringContainsString('Belum ada file', $html);
        $this->assertStringContainsString('Maksimal 5 MB', $html);
        $this->assertStringContainsString('aria-live="polite"', $html);
        $this->assertStringContainsString('data-file-picker', $html);
    }

    public function test_shared_file_input_can_be_disabled_without_changing_its_native_control(): void
    {
        $html = Blade::render('<x-file-input name="document" disabled accept="application/pdf" />');

        $this->assertStringContainsString('name="document"', $html);
        $this->assertStringContainsString('disabled', $html);
        $this->assertStringContainsString('application/pdf', $html);
        $this->assertStringContainsString('Pilih File', $html);
        $this->assertStringContainsString('PDF', $html);
    }
}
