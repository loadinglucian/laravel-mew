<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DevelopmentDatabaseSeeder;
use Database\Seeders\ProductionDatabaseSeeder;
use Illuminate\Support\Facades\App;

test('the development database seeder returns without seeding outside development', function () {
    App::shouldReceive('environment')
        ->once()
        ->with(['local', 'development'])
        ->andReturnFalse();

    $this->seed(DevelopmentDatabaseSeeder::class);

    expect(User::query()->where('email', 'test@example.com')->exists())->toBeFalse();
});

test('the development database seeder seeds development records in development', function () {
    App::shouldReceive('environment')
        ->once()
        ->with(['local', 'development'])
        ->andReturnTrue();

    $this->seed(DevelopmentDatabaseSeeder::class);

    expect(User::query()->where('email', 'test@example.com')->exists())->toBeTrue();
});

test('the database seeder runs development seeds before production seeds', function () {
    $seeder = Mockery::mock(DatabaseSeeder::class)->makePartial();

    $seeder->shouldReceive('call')
        ->once()
        ->with([
            DevelopmentDatabaseSeeder::class,
            ProductionDatabaseSeeder::class,
        ]);

    $seeder->run();
});
