<?php

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public routes are freely accessible to guests', function () {
    $this->get('/')
        ->assertOk()
        ->assertViewIs('home');

    $this->get('/login')
        ->assertOk()
        ->assertViewIs('login');

    $this->get('/register')
        ->assertOk()
        ->assertViewIs('register');
});

test('guests are redirected to login when accessing private routes', function (string $uri) {
    $this->get($uri)
        ->assertRedirect('/login');
})->with([
    '/panel',
    '/casino',
    '/admin',
]);

test('authenticated minor user can access panel but is redirected from casino with age denial message and forbidden from admin', function () {
    $minorUser = User::factory()->minor()->create([
        'is_admin' => false,
        'age' => 16,
    ]);

    $this->actingAs($minorUser)
        ->get('/panel')
        ->assertOk()
        ->assertViewIs('panel-usuario');

    $this->actingAs($minorUser)
        ->get('/casino')
        ->assertRedirect('/panel')
        ->assertSessionHas('error', 'Acceso denegado: Debes ser mayor de edad');

    $this->actingAs($minorUser)
        ->get('/admin')
        ->assertForbidden();
});

test('authenticated adult normal user can access panel and casino but is forbidden from admin', function () {
    $adultUser = User::factory()->adult()->create([
        'is_admin' => false,
        'age' => 25,
    ]);

    $this->actingAs($adultUser)
        ->get('/panel')
        ->assertOk()
        ->assertViewIs('panel-usuario');

    $this->actingAs($adultUser)
        ->get('/casino')
        ->assertOk()
        ->assertViewIs('casino');

    $this->actingAs($adultUser)
        ->get('/admin')
        ->assertForbidden();
});

test('authenticated adult admin user can access panel, casino, and admin office', function () {
    $adminUser = User::factory()->admin()->adult()->create([
        'age' => 35,
    ]);

    $this->actingAs($adminUser)
        ->get('/panel')
        ->assertOk()
        ->assertViewIs('panel-usuario');

    $this->actingAs($adminUser)
        ->get('/casino')
        ->assertOk()
        ->assertViewIs('casino');

    $this->actingAs($adminUser)
        ->get('/admin')
        ->assertOk()
        ->assertViewIs('panel-admin');
});

test('user seeder creates the three required test profiles', function () {
    $this->seed(UserSeeder::class);

    $admin = User::where('email', 'admin@resort.com')->first();
    $adult = User::where('email', 'adulto@resort.com')->first();
    $minor = User::where('email', 'menor@resort.com')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->is_admin)->toBeTrue()
        ->and($admin->age)->toBeGreaterThanOrEqual(18);

    expect($adult)->not->toBeNull()
        ->and($adult->is_admin)->toBeFalse()
        ->and($adult->age)->toBeGreaterThanOrEqual(18);

    expect($minor)->not->toBeNull()
        ->and($minor->is_admin)->toBeFalse()
        ->and($minor->age)->toBeLessThan(18);
});
