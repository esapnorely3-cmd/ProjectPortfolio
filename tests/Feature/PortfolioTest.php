<?php

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('the portfolio page displays the latest three saved projects', function () {
    Project::factory()->create([
        'title' => 'Older Project',
        'created_at' => now()->subDays(3),
    ]);
    Project::factory()->create([
        'title' => 'Middle Project',
        'created_at' => now()->subDays(2),
    ]);
    Project::factory()->create([
        'title' => 'Newest Project',
        'created_at' => now(),
    ]);
    Project::factory()->create([
        'title' => 'Newer Project',
        'created_at' => now()->subDay(),
    ]);

    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->where('profile.name', 'ESAPN')
            ->has('skills', 6)
            ->has('projects', 3)
            ->where('projects.0.title', 'Newest Project')
            ->where('projects.1.title', 'Newer Project')
            ->where('projects.2.title', 'Middle Project'));
});
