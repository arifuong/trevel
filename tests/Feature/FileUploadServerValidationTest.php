<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadServerValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $qaAdmin = User::firstOrCreate(
            ['email' => 'qa.upload.admin@example.test'],
            [
                'name' => 'QA Upload Admin',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );
        $this->actingAs($qaAdmin);
    }

    public function test_gallery_rejects_an_oversized_image_without_creating_a_record(): void
    {
        $before = DB::table('galleries')->count();

        $response = $this->from(route('admin.galleries.create'))->post(route('admin.galleries.store'), [
            'type' => 'photo',
            'title' => 'qa oversized gallery validation',
            'image' => UploadedFile::fake()->image('qa-large.png')->size(5121),
        ]);

        $response->assertSessionHasErrors('image');
        $this->assertSame($before, DB::table('galleries')->count());
    }

    public function test_gallery_rejects_a_wrong_file_type_without_creating_a_record(): void
    {
        $before = DB::table('galleries')->count();

        $response = $this->from(route('admin.galleries.create'))->post(route('admin.galleries.store'), [
            'type' => 'photo',
            'title' => 'qa invalid gallery type validation',
            'image' => UploadedFile::fake()->create('qa-invalid.txt', 12, 'text/plain'),
        ]);

        $response->assertSessionHasErrors('image');
        $this->assertSame($before, DB::table('galleries')->count());
    }
}
