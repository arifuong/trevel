<?php

namespace Tests\Feature;

use App\Models\Gallery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class LandingGalleryDisplayLimitTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::forget('landing_galleries_data');
    }

    private function createActiveGalleries(int $count): array
    {
        $titles = [];

        for ($i = 1; $i <= $count; $i++) {
            $title = sprintf('GALERI LANDING LIMIT %02d', $i);
            $titles[] = $title;

            Gallery::create([
                'title' => $title,
                'type' => 'photo',
                'image_path' => 'galleries/dummy-' . $i . '.jpg',
                'sort_order' => $i,
                'is_active' => true,
            ]);
        }

        return $titles;
    }

    private function gallerySection(string $html): string
    {
        $this->assertMatchesRegularExpression('/<section id="galeri".*?<\/section>/si', $html);

        preg_match('/<section id="galeri".*?<\/section>/si', $html, $matches);

        return $matches[0];
    }

    public function test_three_or_fewer_galleries_are_all_shown_without_catalog_button(): void
    {
        $titles = $this->createActiveGalleries(3);

        $response = $this->get(route('home'));

        $response->assertOk();
        $section = $this->gallerySection($response->getContent());

        foreach ($titles as $title) {
            $this->assertStringContainsString($title, $section);
        }

        $this->assertStringNotContainsString('Lihat galeri lengkap', $section);
        $this->assertStringNotContainsString('hidden lg:block', $section);
    }

    public function test_four_to_six_galleries_show_mobile_limit_and_hide_button_on_desktop(): void
    {
        $titles = $this->createActiveGalleries(5);

        $response = $this->get(route('home'));

        $response->assertOk();
        $section = $this->gallerySection($response->getContent());

        foreach ($titles as $title) {
            $this->assertStringContainsString($title, $section);
        }

        $this->assertStringContainsString('Lihat galeri lengkap', $section);
        $this->assertStringContainsString('flex justify-center lg:hidden', $section);
        $this->assertSame(2, substr_count($section, 'hidden lg:block'));
    }

    public function test_more_than_six_galleries_render_only_six_on_landing_with_button_for_mobile_and_desktop(): void
    {
        $titles = $this->createActiveGalleries(8);

        $response = $this->get(route('home'));

        $response->assertOk();
        $section = $this->gallerySection($response->getContent());

        foreach (array_slice($titles, 0, 6) as $title) {
            $this->assertStringContainsString($title, $section);
        }
        $this->assertStringNotContainsString($titles[6], $section);
        $this->assertStringNotContainsString($titles[7], $section);

        $this->assertStringContainsString('Lihat galeri lengkap', $section);
        $this->assertStringNotContainsString('flex justify-center lg:hidden', $section);
        $this->assertSame(3, substr_count($section, 'hidden lg:block'));

        $catalog = $this->get(route('galeri'));
        $catalog->assertOk();
        foreach ($titles as $title) {
            $catalog->assertSee($title);
        }
    }
}
