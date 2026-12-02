<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ResponsiveViewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_render_with_day_night_toggle_and_responsive_layout(): void
    {
        $this->seed(DatabaseSeeder::class);

        $service = Service::where('is_active', true)->firstOrFail();
        $project = Project::where('is_active', true)->firstOrFail();
        $post = BlogPost::where('is_published', true)->firstOrFail();

        $routes = [
            '/',
            '/about',
            '/services',
            '/services/'.$service->slug,
            '/portfolio',
            '/portfolio/'.$project->slug,
            '/blog',
            '/blog/'.$post->slug,
            '/contact',
            '/privacy-policy',
            '/terms-and-conditions',
            '/data-security-policy',
            '/data-retention-policy',
            '/grievance-officer',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertOk();
            $response->assertSee('data-theme-toggle', false);
            $response->assertSee('cbc_theme', false);
            $response->assertSee('overflow-x-clip', false);
        }
    }

    public function test_admin_pages_render_with_day_night_toggle_and_security_center(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = new User([
            'name' => 'Admin Reviewer',
            'email' => 'reviewer@craftbycode.test',
            'password' => Hash::make('Str0ng!Pass#2026'),
        ]);
        $admin->role = 'admin';
        $admin->is_active = true;
        $admin->save();

        $publicAuthRoutes = ['/admin/login', '/admin/forgot-password'];
        foreach ($publicAuthRoutes as $uri) {
            $res = $this->get($uri);
            $res->assertOk();
            $res->assertSee('data-theme-toggle', false);
        }

        $protectedRoutes = [
            '/admin/dashboard',
            '/admin/services',
            '/admin/projects',
            '/admin/testimonials',
            '/admin/blog',
            '/admin/inquiries',
            '/admin/settings',
            '/admin/about-content',
            '/admin/seo',
            '/admin/profile',
            '/admin/security',
        ];

        foreach ($protectedRoutes as $uri) {
            $res = $this->actingAs($admin)->get($uri);
            $res->assertOk();
            $res->assertSee('data-theme-toggle', false);
            $res->assertSee('admin-shell', false);
        }
    }

    public function test_admin_resource_show_routes_redirect_to_edit_cleanly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('role', 'admin')->firstOrFail();
        $project = Project::firstOrFail();
        $post = BlogPost::firstOrFail();
        $service = Service::firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/projects/'.$project->id)
            ->assertRedirect(route('admin.projects.edit', $project->id));

        $this->actingAs($admin)
            ->get('/admin/blog/'.$post->id)
            ->assertRedirect(route('admin.blog.edit', $post->id));

        $this->actingAs($admin)
            ->get('/admin/services/'.$service->id)
            ->assertRedirect(route('admin.services.edit', $service->id));
    }

    public function test_about_page_rebrands_legacy_uppage_and_does_not_duplicate_story(): void
    {
        \App\Models\AboutContent::updateOrCreate(
            ['section_key' => 'intro'],
            [
                'title' => 'About UpPage Technology',
                'subtitle' => 'About UpPage Technology',
                'content' => 'Founded with a passion for software craftsmanship, UpPage Technology empowers startups and enterprises with high-velocity digital solutions. We bridge the gap between creative visual design and complex technical architecture to engineer digital products that solve real-world problems and generate measurable ROI.',
                'is_active' => true,
            ]
        );

        \App\Models\AboutContent::updateOrCreate(
            ['section_key' => 'story'],
            [
                'title' => 'Our Story',
                'subtitle' => 'How We Started',
                'content' => 'UpPage Technology started as a tight-knit collective of seasoned engineers and product designers frustrated with bureaucratic agencies that overpromised and underdelivered. We resolved to construct an engineering firm centered on transparent communication, clean code craftsmanship, and relentless commitment to client success. Over the past 5+ years, we have grown into a trusted technology partner for startups, unicorns, and established businesses across North America, Europe, and Asia.',
                'is_active' => true,
            ]
        );

        $response = $this->get('/about');
        $response->assertOk();
        $response->assertDontSee('UpPage', false);
        $response->assertDontSee('5+ years', false);
        $response->assertDontSee('unicorns', false);
        $response->assertDontSee('high-velocity digital solutions', false);
        $response->assertDontSee('measurable ROI', false);
        $response->assertSee('CraftByCode is a modern web and software development studio', false);
        $response->assertSee('CraftByCode was founded by passionate engineers and designers', false);
        $response->assertSee('As a newly established digital studio', false);
        $response->assertSee('w-11 h-11 rounded-full bg-white shadow-md', false);
    }
}

