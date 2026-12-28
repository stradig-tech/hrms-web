<?php

namespace Tests\Feature;

use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BrandLogoManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_super_admin_can_access_branding_settings(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('admin.settings.branding'))
            ->assertRedirect(route('admin.login'));

        foreach (['hr@example.com', 'teamlead@example.com', 'employee@example.com'] as $email) {
            $this->post(route('admin.login.submit'), [
                'email' => $email,
                'password' => DemoSeeder::DEMO_PASSWORD,
            ]);

            $this->get(route('admin.settings.branding'))->assertForbidden();

            $guard = match ($email) {
                'hr@example.com' => '/hr_admin/logout',
                'teamlead@example.com' => '/team_lead/logout',
                default => '/employee/logout',
            };
            $this->post($guard);
        }
    }

    public function test_super_admin_can_upload_replace_and_reset_brand_logo(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@example.com',
            'password' => DemoSeeder::DEMO_PASSWORD,
        ])->assertRedirect('/admin/dashboard');

        // Branding page loads with default logo
        $this->get(route('admin.settings.branding'))
            ->assertOk()
            ->assertSee('Default Logo Active')
            ->assertSee(asset('images/logo.png'), false);

        // Reject invalid file type (SVG blocked)
        $svg = UploadedFile::fake()->create('evil.svg', 10, 'image/svg+xml');
        $this->post(route('admin.settings.logo.update'), ['logo' => $svg])
            ->assertSessionHasErrors('logo');

        // Upload valid PNG logo
        $firstFile = UploadedFile::fake()->image('brand-one.png', 400, 120);
        $this->post(route('admin.settings.logo.update'), ['logo' => $firstFile])
            ->assertRedirect(route('admin.settings.branding'))
            ->assertSessionHas('success');

        $firstPath = Setting::getValue(Setting::SITE_LOGO_KEY);
        $this->assertNotNull($firstPath);
        Storage::disk('public')->assertExists($firstPath);

        $firstUrl = asset('storage/' . $firstPath);

        // Appears on home, login, and admin dashboard
        $this->get(route('home'))->assertOk()->assertSee($firstUrl, false);
        $this->get(route('admin.login'))->assertOk()->assertSee($firstUrl, false);
        $this->get(route('admin.dashboard'))->assertOk()->assertSee($firstUrl, false);
        $this->get(route('admin.settings.branding'))->assertOk()->assertSee('Custom Logo Active');

        // Replace logo removes previous file
        $secondFile = UploadedFile::fake()->image('brand-two.png', 400, 120);
        $this->post(route('admin.settings.logo.update'), ['logo' => $secondFile])
            ->assertRedirect(route('admin.settings.branding'))
            ->assertSessionHas('success');

        $secondPath = Setting::getValue(Setting::SITE_LOGO_KEY);
        $this->assertNotNull($secondPath);
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        // Reset removes custom file and reverts to default logo
        $this->delete(route('admin.settings.logo.reset'))
            ->assertRedirect(route('admin.settings.branding'))
            ->assertSessionHas('success');

        Storage::disk('public')->assertMissing($secondPath);
        $this->assertNull(Setting::getValue(Setting::SITE_LOGO_KEY));
        $this->get(route('home'))->assertOk()->assertSee(asset('images/logo.png'), false);
    }
}
