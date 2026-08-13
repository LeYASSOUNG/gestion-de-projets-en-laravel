<?php

namespace Tests\Feature;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class UserCreationAndLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Création des rôles Spatie pour les tests
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'chef_projet']);
    }

    public function test_admin_can_create_user_and_new_user_can_login_successfully()
    {
        /** @var User $admin */
        $admin = User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin.test@ges-pro.com',
            'password' => \Illuminate\Support\Facades\Hash::make('AdminPass123'),
        ]);
        $admin->assignRole('admin');

        $newUserEmail = 'newuser@ges-pro.com';
        $newUserPassword = 'NewUserSecret2024';

        // 1. L'administrateur crée un nouvel utilisateur via UserController
        $response = $this->actingAs($admin)->post(route('users.store'), [
            'name'     => 'Nouvel Utilisateur Test',
            'email'    => $newUserEmail,
            'password' => $newUserPassword,
            'role'     => 'chef_projet',
        ]);

        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['email' => $newUserEmail]);

        // Déconnexion de l'administrateur
        Auth::logout();

        // 2. Le nouvel utilisateur tente de se connecter
        $loginResponse = $this->post(route('login'), [
            'email'    => $newUserEmail,
            'password' => $newUserPassword,
        ]);

        $loginResponse->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs(User::where('email', $newUserEmail)->first());
    }
}
