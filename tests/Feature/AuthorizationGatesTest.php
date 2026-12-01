<?php

declare(strict_types=1);

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Gate;

test('developers can manage structure and edit content', function () {
    $developer = User::factory()->developer()->create();

    expect(Gate::forUser($developer)->allows('manage-structure'))->toBeTrue()
        ->and(Gate::forUser($developer)->allows('edit-content'))->toBeTrue();
});

test('editors can edit content but cannot manage structure', function () {
    $editor = User::factory()->editor()->create();

    expect(Gate::forUser($editor)->allows('edit-content'))->toBeTrue()
        ->and(Gate::forUser($editor)->denies('manage-structure'))->toBeTrue();
});

test('guests are denied both gates', function () {
    expect(Gate::allows('manage-structure'))->toBeFalse()
        ->and(Gate::allows('edit-content'))->toBeFalse();
});

test('new users default to the editor role', function () {
    $user = User::create([
        'name' => 'New User',
        'email' => 'new@example.com',
        'password' => 'password',
    ]);

    expect($user->role)->toBe(UserRole::Editor)
        ->and($user->fresh()->role)->toBe(UserRole::Editor);
});

test('role cannot be mass assigned', function () {
    $user = User::create([
        'name' => 'Sneaky User',
        'email' => 'sneaky@example.com',
        'password' => 'password',
        'role' => UserRole::Developer->value,
    ]);

    expect($user->fresh()->role)->toBe(UserRole::Editor);
});

test('the database seeder creates one developer and one editor', function () {
    $this->seed(DatabaseSeeder::class);

    expect(User::where('role', UserRole::Developer)->count())->toBe(1)
        ->and(User::where('role', UserRole::Editor)->count())->toBe(1);
});
