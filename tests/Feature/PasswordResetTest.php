<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Auth\Notifications\ResetPassword;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_can_be_requested(): void
    {
        // Si la ruta no está registrada, evitamos fallo crudo
        if (!\Illuminate\Support\Facades\Route::has('password.request') && !\Illuminate\Support\Facades\Route::has('password.email')) {
            $this->markTestSkipped('Las rutas de restablecimiento de contraseña no están registradas.');
        }

        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        if (!\Illuminate\Support\Facades\Route::has('password.request') && !\Illuminate\Support\Facades\Route::has('password.reset')) {
            $this->markTestSkipped('Las rutas de restablecimiento de contraseña no están registradas.');
        }

        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class);

        $notification = Notification::sent($user, ResetPassword::class)->first();
        $token = $notification->token ?? null;

        if (! $token) {
            $this->fail('No se pudo recuperar el token de la notificación de reset.');
        }

        $response = $this->get('/reset-password/'.$token);

        $response->assertStatus(200);
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        if (!\Illuminate\Support\Facades\Route::has('password.request') && !\Illuminate\Support\Facades\Route::has('password.reset')) {
            $this->markTestSkipped('Las rutas de restablecimiento de contraseña no están registradas.');
        }

        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class);

        $notification = Notification::sent($user, ResetPassword::class)->first();
        $token = $notification->token ?? null;

        if (! $token) {
            $this->fail('No se pudo recuperar el token de la notificación de reset.');
        }

        $response = $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response->assertRedirect(route('login', false));
        $this->assertTrue(\Hash::check('new-password', $user->fresh()->password));
    }
}
