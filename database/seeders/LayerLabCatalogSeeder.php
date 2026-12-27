<?php

namespace Database\Seeders;

use App\Models\PrintModel;
use App\Models\PrintPrinter;
use App\Models\PrintRegion;
use App\Models\PrintRegionRate;
use Illuminate\Database\Seeder;

class LayerLabCatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regions = [
            ['code' => 'us', 'name' => 'United States', 'currency' => 'USD', 'locale' => 'en-US', 'sort_order' => 1, 'prices' => ['pla' => 8, 'petg' => 10, 'resin' => 14, 'nylon' => 22]],
            ['code' => 'id', 'name' => 'Indonesia', 'currency' => 'IDR', 'locale' => 'id-ID', 'sort_order' => 2, 'prices' => ['pla' => 125000, 'petg' => 160000, 'resin' => 220000, 'nylon' => 340000]],
            ['code' => 'eu', 'name' => 'European Union', 'currency' => 'EUR', 'locale' => 'de-DE', 'sort_order' => 3, 'prices' => ['pla' => 7.5, 'petg' => 9.5, 'resin' => 13, 'nylon' => 20]],
            ['code' => 'uk', 'name' => 'United Kingdom', 'currency' => 'GBP', 'locale' => 'en-GB', 'sort_order' => 4, 'prices' => ['pla' => 6.5, 'petg' => 8.5, 'resin' => 11.5, 'nylon' => 18]],
            ['code' => 'sg', 'name' => 'Singapore', 'currency' => 'SGD', 'locale' => 'en-SG', 'sort_order' => 5, 'prices' => ['pla' => 10.9, 'petg' => 14.5, 'resin' => 19, 'nylon' => 30]],
            ['code' => 'au', 'name' => 'Australia', 'currency' => 'AUD', 'locale' => 'en-AU', 'sort_order' => 6, 'prices' => ['pla' => 12, 'petg' => 15.5, 'resin' => 21, 'nylon' => 33]],
        ];

        foreach ($regions as $regionData) {
            $region = PrintRegion::query()->updateOrCreate(
                ['code' => $regionData['code']],
                [
                    'name' => $regionData['name'],
                    'currency' => $regionData['currency'],
                    'locale' => $regionData['locale'],
                    'sort_order' => $regionData['sort_order'],
                    'is_active' => true,
                ],
            );

            foreach ($regionData['prices'] as $materialCode => $unitPrice) {
                PrintRegionRate::query()->updateOrCreate(
                    ['region_code' => $region->code, 'material_code' => $materialCode],
                    ['unit_price' => $unitPrice],
                );
            }
        }

        $models = [
            ['slug' => '3dbenchy', 'name' => '3DBenchy', 'category' => 'Calibration', 'description' => 'The classic little calibration boat.', 'estimated_print_minutes' => 89],
            ['slug' => 'spiral-vase', 'name' => 'Spiral Vase', 'category' => 'Decor', 'description' => 'A twisted, fluted desktop vase.', 'estimated_print_minutes' => 200],
            ['slug' => 'drive-gear', 'name' => 'Drive Gear', 'category' => 'Mechanical', 'description' => 'A ten-tooth gear for fit tests.', 'estimated_print_minutes' => 123],
            ['slug' => 'desk-phone-stand', 'name' => 'Desk Phone Stand', 'category' => 'Utility', 'description' => 'A low-profile cradle for your desk.', 'estimated_print_minutes' => 136],
        ];

        PrintModel::query()
            ->whereIn('slug', ['ripple-vase', 'stack-planter', 'orbit-gear-set'])
            ->update(['is_featured' => false]);

        foreach ($models as $modelData) {
            PrintModel::query()->updateOrCreate(
                ['slug' => $modelData['slug']],
                [...$modelData, 'is_featured' => true],
            );
        }

        $printers = [
            ['slug' => 'bambu-lab-x1-carbon', 'name' => 'Bambu Lab X1 Carbon', 'technology' => 'FDM · FILAMENT', 'description' => 'Enclosed · Fast and versatile', 'build_volume' => '256 × 256 × 256 mm', 'material_code' => 'pla', 'estimated_print_minutes' => 89, 'rating' => 4.9, 'sort_order' => 1],
            ['slug' => 'prusa-mk4s', 'name' => 'Prusa MK4S', 'technology' => 'FDM · FILAMENT', 'description' => 'Open frame · Consistent detail', 'build_volume' => '250 × 210 × 220 mm', 'material_code' => 'pla', 'estimated_print_minutes' => 123, 'rating' => 4.8, 'sort_order' => 2],
            ['slug' => 'creality-ender-3-v3', 'name' => 'Creality Ender-3 V3', 'technology' => 'FDM · FILAMENT', 'description' => 'Open frame · Budget friendly', 'build_volume' => '220 × 220 × 250 mm', 'material_code' => 'pla', 'estimated_print_minutes' => 136, 'rating' => 4.7, 'sort_order' => 3],
        ];

        foreach ($printers as $printerData) {
            PrintPrinter::query()->updateOrCreate(
                ['slug' => $printerData['slug']],
                [...$printerData, 'is_active' => true],
            );
        }
    }
}
