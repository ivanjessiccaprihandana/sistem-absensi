<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Pages\Auth\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']));

        return $user;
    }

    public function test_guest_is_redirected_to_login_when_downloading_attendance_pdf(): void
    {
        $this->get(route('rekap.presensi.pdf'))
            ->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_user_without_admin_role_cannot_download_attendance_pdf(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('rekap.presensi.pdf'))
            ->assertForbidden();
    }

    public function test_admin_can_download_attendance_pdf(): void
    {
        $this->actingAs($this->admin())
            ->get(route('rekap.presensi.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_user_without_admin_role_cannot_open_admin_panel(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_open_admin_panel(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin')
            ->assertOk();
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            Livewire::test(Login::class)
                ->fillForm(['email' => $user->email, 'password' => 'wrong-password'])
                ->call('authenticate')
                ->assertHasFormErrors(['email']);
        }

        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'wrong-password'])
            ->call('authenticate')
            ->assertHasNoFormErrors()
            ->assertNotified();

        $this->assertGuest();
    }
}
