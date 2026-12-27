<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111016">
    <meta name="description" content="Design in 3D, find a printer, and order a locally priced print with LayerLab.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LayerLab — Build it in 3D. Make it real.')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('partials.site-header')
    <main class="page-shell @yield('page-class')">
        @yield('content')
    </main>
    @include('partials.site-footer')

    <dialog class="app-dialog" id="workspace-dialog" aria-labelledby="workspace-dialog-title">
        <form method="dialog" class="dialog-close-form"><button class="dialog-close" aria-label="Close dialog">×</button></form>
        <div class="dialog-kicker"><span class="kicker-dot"></span> LAYERLAB WORKSPACE</div>
        <h2 id="workspace-dialog-title" data-i18n="workspaceDialogTitle">Bring your model to the bench.</h2>
        <p data-i18n="workspaceDialogDescription">Select an STL, 3MF, or OBJ file. STL mesh previews are rendered locally in your browser.</p>
        <label class="upload-zone" for="model-upload"><span class="upload-icon">↑</span><strong data-i18n="uploadModel">Choose a 3D model</strong><span data-i18n="uploadHint">STL, 3MF, or OBJ · stays on your device</span><input id="model-upload" type="file" accept=".stl,.3mf,.obj"></label>
        <div class="upload-feedback" id="upload-feedback" aria-live="polite"></div>
        <div class="dialog-note"><span>✦</span> <span data-i18n="workspaceDialogFootnote">Your model stays on your device. 3MF and OBJ previews are not supported yet.</span></div>
    </dialog>

    <dialog class="app-dialog order-dialog" id="order-dialog" aria-labelledby="order-dialog-title">
        <form method="dialog" class="dialog-close-form"><button class="dialog-close" aria-label="Close dialog">×</button></form>
        <div class="dialog-kicker"><span class="kicker-dot"></span> LAYERLAB PRINT STUDIO</div>
        <h2 id="order-dialog-title" data-i18n="orderDialogTitle">Let’s make it real.</h2>
        <p data-i18n="orderDialogDescription">Get an instant, indicative estimate for your region.</p>
        <label class="field-label" for="quote-model" data-i18n="modelLabel">Model</label>
        <select class="dialog-select" id="quote-model">
            <option value="" data-i18n="customModel">Custom model</option>
            @foreach ($models as $model)
                <option value="{{ $model->id }}">{{ $model->name }}</option>
            @endforeach
        </select>
        <label class="field-label" for="custom-model-name" data-i18n="customModelNameLabel">Custom model name</label>
        <input class="dialog-select" id="custom-model-name" type="text" maxlength="120" data-i18n-placeholder="customModelNamePlaceholder" placeholder="Name your model">
        <div class="form-row">
            <div>
                <label class="field-label" for="quote-material" data-i18n="materialLabel">Material</label>
                <select class="dialog-select" id="quote-material">
                    <option value="pla">PLA · everyday</option>
                    <option value="petg">PETG · durable</option>
                    <option value="resin">Resin · high detail</option>
                    <option value="nylon">Nylon · SLS</option>
                </select>
            </div>
            <div>
                <label class="field-label" for="quote-quantity" data-i18n="quantityLabel">Quantity</label>
                <input class="dialog-select" id="quote-quantity" type="number" min="1" max="25" value="1">
            </div>
        </div>
        <div class="quote-result"><span data-i18n="estimatedTotal">Estimated total</span><strong id="quote-total">$8.00</strong><small id="quote-region-note">United States · USD</small></div>
        <button class="button button-primary quote-submit" type="button" id="request-quote"><span data-i18n="requestQuote">Request a quote</span> <span>→</span></button>
        <div class="quote-feedback" id="quote-feedback" aria-live="polite"></div>
        <p class="quote-disclaimer" data-i18n="quoteDisclaimer">No payment required. Final pricing is confirmed with your print provider.</p>
    </dialog>

    <script>
        window.layerLabConfig = {
            regions: {{ Illuminate\Support\Js::from($regionConfig) }},
            printers: {{ Illuminate\Support\Js::from($printers->map(fn ($printer) => [
                'id' => $printer->id,
                'name' => $printer->name,
                'technology' => $printer->technology,
                'description' => $printer->description,
                'buildVolume' => $printer->build_volume,
                'materialCode' => $printer->material_code,
                'estimatedMinutes' => $printer->estimated_print_minutes,
                'rating' => $printer->rating,
            ])) }}
        };
    </script>
</body>
</html>
