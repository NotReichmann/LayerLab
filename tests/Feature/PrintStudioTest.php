<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\LayerLabCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrintStudioTest extends TestCase
{
    use RefreshDatabase;

    public function test_workspace_library_guide_and_printer_pages_render_their_database_catalogs(): void
    {
        $this->withoutVite();
        $this->seed(LayerLabCatalogSeeder::class);
        $this->actingAs(User::factory()->create());

        $this->get(route('workspace'))
            ->assertOk()
            ->assertSee('Print Workspace')
            ->assertSee('Bambu Lab X1 Carbon')
            ->assertSee('3DBenchy');

        $this->get(route('models'))
            ->assertOk()
            ->assertSee('Model Library')
            ->assertSee('Spiral Vase')
            ->assertSee('Desk Phone Stand');

        $this->get(route('guide'))
            ->assertOk()
            ->assertSee('3D Print Guide')
            ->assertSee('Get your model ready');

        $this->get(route('printers'))
            ->assertOk()
            ->assertSee('Compare Printers')
            ->assertSee('Prusa MK4S')
            ->assertSee('256 × 256 × 256 mm');
    }
}
