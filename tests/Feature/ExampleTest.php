<?php

namespace Tests\Feature;

use Database\Seeders\LayerLabCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_the_print_studio_and_regional_pricing(): void
    {
        $this->withoutVite();
        $this->seed(LayerLabCatalogSeeder::class);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('LayerLab — Build it in 3D. Make it real.')
            ->assertSee('Indonesia')
            ->assertSee('125000')
            ->assertSee('id-ID')
            ->assertSee('3DBenchy')
            ->assertSee('Request a quote');
    }
}
