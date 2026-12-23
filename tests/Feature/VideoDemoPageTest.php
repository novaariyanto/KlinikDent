<?php

namespace Tests\Feature;

use App\Support\DemoVideos;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\TenantSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoDemoPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RolePermissionSeeder::class,
            TenantSeeder::class,
            UserSeeder::class,
        ]);
    }

    public function test_page_shows_three_roles_with_coming_soon_when_no_video_is_set(): void
    {
        config([
            'demo.videos.owner.url' => null,
            'demo.videos.operator.url' => null,
            'demo.videos.dokter.url' => null,
        ]);

        $this->get(route('marketing.video-demo'))
            ->assertOk()
            ->assertSee('Owner Klinik: alur pasien dan laporan klinik')
            ->assertSee('Operator Klinik: dari pendaftaran sampai kasir')
            ->assertSee('Dokter Gigi: SOAP, odontogram, sampai ringkasan pulang')
            ->assertSee('Video Owner Klinik sedang diproduksi.')
            ->assertSee('Alur yang ditampilkan')
            ->assertSee(route('login.demo', 'owner'), false)
            ->assertSee(route('login.demo', 'operator'), false)
            ->assertSee(route('login.demo', 'dokter'), false)
            ->assertDontSee('VideoObject', false)
            ->assertDontSee('data-seek="', false);
    }

    public function test_youtube_and_file_videos_render_players_chapters_and_schema(): void
    {
        config([
            'demo.videos.owner.url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'demo.videos.owner.uploaded_at' => '2026-12-24',
            'demo.videos.operator.url' => '/videos/demo-operator.mp4',
            'demo.videos.operator.poster' => '/videos/demo-operator.jpg',
            'demo.videos.operator.uploaded_at' => '2026-12-24',
            'demo.videos.dokter.url' => 'javascript:alert(1)',
        ]);

        $response = $this->get(route('marketing.video-demo'))->assertOk();

        $response->assertSee('data-youtube-src="https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ"', false)
            ->assertSee('https://i.ytimg.com/vi/dQw4w9WgXcQ/hqdefault.jpg', false)
            ->assertSee('<source src="'.url('/videos/demo-operator.mp4').'">', false)
            ->assertSee('data-seek="165"', false)
            ->assertSee('"@type":"VideoObject"', false)
            ->assertSee('"embedUrl":"https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ"', false)
            ->assertSee('"contentUrl":"'.url('/videos/demo-operator.mp4').'"', false)
            ->assertDontSee('javascript:alert', false)
            ->assertSee('Video Dokter Gigi sedang diproduksi.');
    }

    public function test_source_parser_accepts_common_youtube_links_and_rejects_unsafe_schemes(): void
    {
        foreach ([
            'https://youtu.be/dQw4w9WgXcQ',
            'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'https://youtube.com/shorts/dQw4w9WgXcQ?feature=share',
            'https://www.youtube.com/watch?list=abc&v=dQw4w9WgXcQ',
        ] as $url) {
            $this->assertSame('dQw4w9WgXcQ', DemoVideos::source($url)['youtubeId'], $url);
        }

        $this->assertNull(DemoVideos::source('data:video/mp4;base64,AAAA')['kind']);
        $this->assertNull(DemoVideos::source('//evil.example/x.mp4')['kind']);
        $this->assertSame('file', DemoVideos::source('https://cdn.example.com/a.mp4')['kind']);
        $this->assertSame('3:05', DemoVideos::clock(185));
    }

    public function test_page_is_linked_from_navigation_and_sitemap(): void
    {
        $this->get(route('home'))->assertOk()->assertSee(route('marketing.video-demo'), false);
        $this->get(route('sitemap'))->assertOk()->assertSee(route('marketing.video-demo'), false);
    }
}
