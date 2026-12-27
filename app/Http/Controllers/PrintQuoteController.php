<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePrintQuoteRequest;
use App\Models\PrintModel;
use App\Models\PrintQuote;
use App\Models\PrintRegion;
use Illuminate\Http\JsonResponse;

class PrintQuoteController extends Controller
{
    public function store(StorePrintQuoteRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $region = PrintRegion::query()->where('code', $validated['region_code'])->firstOrFail();
        $rate = $region->rates()->where('material_code', $validated['material_code'])->first();

        if ($rate === null) {
            return response()->json([
                'message' => 'This material is not available in the selected region.',
                'errors' => ['material_code' => ['This material is not available in the selected region.']],
            ], 422);
        }

        $printModel = isset($validated['print_model_id'])
            ? PrintModel::query()->findOrFail($validated['print_model_id'])
            : null;
        $quantity = (int) $validated['quantity'];
        $unitPrice = (float) $rate->unit_price;

        $quote = PrintQuote::query()->create([
            'region_code' => $region->code,
            'print_model_id' => $printModel?->id,
            'model_name' => $printModel?->name ?? $validated['model_name'],
            'material_code' => $rate->material_code,
            'quantity' => $quantity,
            'currency' => $region->currency,
            'unit_price' => $unitPrice,
            'total_price' => round($unitPrice * $quantity, 2),
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Your quote request has been saved.',
            'quote' => [
                'id' => $quote->id,
                'status' => $quote->status,
                'model' => $quote->model_name,
                'material' => $quote->material_code,
                'quantity' => $quote->quantity,
                'currency' => $quote->currency,
                'unit_price' => $quote->unit_price,
                'total_price' => $quote->total_price,
            ],
        ], 201);
    }
}
