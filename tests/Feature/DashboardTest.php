<?php

use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('shows a greeting and the user\'s recent sites', function () {
    $user = User::factory()->create(['name' => 'Test User']);

    Site::factory()->for($user)->active()->create(['domain' => 'fredslund.dk']);
    Site::factory()->for($user)->create(['domain' => 'awesome-site.dk', 'status' => 'error']);

    $response = $this->actingAs($user)->get('/');

    $response->assertSuccessful()
        ->assertSee('Test User')
        ->assertSee('fredslund.dk')
        ->assertSee('awesome-site.dk');
});
