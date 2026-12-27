<?php

namespace Tests\Feature;

use App\Models\PrintModel;
use App\Models\PrintQuote;
use Database\Seeders\LayerLabCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrintQuoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_indonesia_quote_is_saved_with_a_server_calculated_total(): void
    {
        $this->seed(LayerLabCatalogSeeder::class);
        $model = PrintModel::query()->where('slug', '3dbenchy')->firstOrFail();

        $response = $this->postJson('/quotes', [
            'region_code' => 'id',
            'print_model_id' => $model->id,
            'material_code' => 'resin',
            'quantity' => 3,
            'currency' => 'USD',
            'unit_price' => 1,
            'total_price' => 1,
        ]);

        $response->assertCreated()
            ->assertJsonPath('quote.currency', 'IDR')
            ->assertJsonPath('quote.total_price', '660000.00')
            ->assertJsonPath('quote.status', 'pending');

        $quote = PrintQuote::query()->sole();
        $this->assertSame('3DBenchy', $quote->model_name);
        $this->assertSame('resin', $quote->material_code);
        $this->assertSame(3, $quote->quantity);
        $this->assertSame('220000.00', $quote->unit_price);
        $this->assertSame('660000.00', $quote->total_price);
        $this->assertSame('id', $quote->region_code);
    }

    public function test_quote_with_a_quantity_above_the_limit_returns_422_without_saving(): void
    {
        $this->seed(LayerLabCatalogSeeder::class);

        $response = $this->postJson('/quotes', [
            'region_code' => 'id',
            'model_name' => 'Custom model',
            'material_code' => 'pla',
            'quantity' => 26,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['quantity']);
        $this->assertDatabaseCount('print_quotes', 0);
    }

    public function test_quote_for_an_unknown_region_returns_422_without_saving(): void
    {
        $this->seed(LayerLabCatalogSeeder::class);

        $response = $this->postJson('/quotes', [
            'region_code' => 'zz',
            'model_name' => 'Custom model',
            'material_code' => 'pla',
            'quantity' => 1,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['region_code']);
        $this->assertDatabaseCount('print_quotes', 0);
    }
}
