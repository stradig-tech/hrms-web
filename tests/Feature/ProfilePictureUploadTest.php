<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\HrAdmin;
use App\Models\Tl;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePictureUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_four_roles_can_upload_replace_and_remove_profile_photo(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $cases = [
            [
                'email'        => 'admin@example.com',
                'model'        => User::class,
                'profile'      => 'admin.profile',
                'photo_update' => 'admin.profile.photo.update',
                'photo_remove' => 'admin.profile.photo.remove',
                'edit_update'  => 'profile.update',
                'logout'       => '/admin/logout',
            ],
            [
                'email'        => 'hr@example.com',
                'model'        => HrAdmin::class,
                'profile'      => 'hr_admin.profile',
                'photo_update' => 'hr_profile.photo.update',
                'photo_remove' => 'hr_profile.photo.remove',
                'edit_update'  => 'hr_profile.update',
                'logout'       => '/hr_admin/logout',
            ],
            [
                'email'        => 'teamlead@example.com',
                'model'        => Tl::class,
                'profile'      => 'team_lead.profile',
                'photo_update' => 'team_lead.profile.photo.update',
                'photo_remove' => 'team_lead.profile.photo.remove',
                'edit_update'  => 'team_lead.profile.update',
                'logout'       => '/team_lead/logout',
            ],
            [
                'email'        => 'employee@example.com',
                'model'        => Employee::class,
                'profile'      => 'employee.profile',
                'photo_update' => 'employee.profile.photo.update',
                'photo_remove' => 'employee.profile.photo.remove',
                'edit_update'  => 'employee.update',
                'logout'       => '/employee/logout',
            ],
        ];

        foreach ($cases as $case) {
            $this->post(route('admin.login.submit'), [
                'email'    => $case['email'],
                'password' => DemoSeeder::DEMO_PASSWORD,
            ]);

            $modelClass = $case['model'];
            $account = $modelClass::where('email', $case['email'])->firstOrFail();

            // Block SVG uploads
            $svg = UploadedFile::fake()->create('avatar.svg', 10, 'image/svg+xml');
            $this->post(route($case['photo_update']), ['profile_picture' => $svg])
                ->assertSessionHasErrors('profile_picture');

            // Upload via profile avatar badge
            $first = UploadedFile::fake()->image('avatar1.png', 200, 200);
            $this->post(route($case['photo_update']), ['profile_picture' => $first])
                ->assertRedirect(route($case['profile']))
                ->assertSessionHas('success');

            $account->refresh();
            $firstPath = $account->profile_picture;
            $this->assertNotNull($firstPath);
            Storage::disk('public')->assertExists($firstPath);

            // Profile page renders uploaded photo
            $this->get(route($case['profile']))
                ->assertOk()
                ->assertSee(asset('storage/' . $firstPath), false);

            // Replace via Edit Profile form
            $second = UploadedFile::fake()->image('avatar2.png', 200, 200);
            $this->put(route($case['edit_update']), [
                'name'            => $account->name,
                'email'           => $account->email,
                'profile_picture' => $second,
            ])->assertRedirect(route($case['profile']))
                ->assertSessionHas('success');

            $account->refresh();
            $secondPath = $account->profile_picture;
            $this->assertNotSame($firstPath, $secondPath);
            Storage::disk('public')->assertMissing($firstPath);
            Storage::disk('public')->assertExists($secondPath);

            // Remove photo via profile page
            $this->delete(route($case['photo_remove']))
                ->assertRedirect(route($case['profile']))
                ->assertSessionHas('success');

            $account->refresh();
            $this->assertNull($account->profile_picture);
            Storage::disk('public')->assertMissing($secondPath);

            $this->post($case['logout']);
        }
    }
}
