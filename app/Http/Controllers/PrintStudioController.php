<?php

namespace App\Http\Controllers;

use App\Models\PrintModel;
use App\Models\PrintPrinter;
use App\Models\PrintRegion;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class PrintStudioController extends Controller
{
    public function index(): View
    {
        return view('layerlab', $this->studioData());
    }

    public function workspace(): View
    {
        return view('workspace', $this->studioData());
    }

    public function models(): View
    {
        return view('models', $this->studioData());
    }

    public function guide(): View
    {
        return view('guide', $this->studioData());
    }

    public function printers(): View
    {
        return view('printers', $this->studioData());
    }

    /**
     * @return array{
     *     models: Collection<int, PrintModel>,
     *     printers: Collection<int, PrintPrinter>,
     *     regions: Collection<int, PrintRegion>,
     *     regionConfig: Collection<string, array{name: string, currency: string, locale: string, prices: Collection<string, float>}>
     * }
     */
    private function studioData(): array
    {
        $regions = PrintRegion::query()
            ->where('is_active', true)
            ->with('rates')
            ->orderBy('sort_order')
            ->get();

        $regionConfig = $regions->mapWithKeys(function (PrintRegion $region): array {
            return [
                $region->code => [
                    'name' => $region->name,
                    'currency' => $region->currency,
                    'locale' => $region->locale,
                    'prices' => $region->rates->mapWithKeys(
                        fn ($rate): array => [$rate->material_code => (float) $rate->unit_price],
                    ),
                ],
            ];
        });

        return [
            'models' => PrintModel::query()->where('is_featured', true)->orderBy('id')->get(),
            'printers' => PrintPrinter::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'regionConfig' => $regionConfig,
            'regions' => $regions,
        ];
    }
}
