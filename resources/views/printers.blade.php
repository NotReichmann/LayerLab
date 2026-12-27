@extends('layouts.layerlab')

@section('title', 'LayerLab — Compare Printers')
@section('content')
    <section class="printers-page">
        <div class="page-heading">
            <div class="section-kicker"><span class="kicker-dot"></span><span data-i18n="printerPageEyebrow">FIND YOUR FIT</span></div>
            <h1><span data-i18n="printerPageTitle">Compare Printers</span><span class="accent-text">.</span></h1>
            <p data-i18n="printerPageDescription">Estimates for a standard PLA print. These are sample estimates, not sliced or measured print results.</p>
        </div>
        <div class="printer-comparison-grid">
            @foreach ($printers as $printer)
                <article class="comparison-card panel" data-printer-card="{{ $printer->id }}">
                    <div class="printer-symbol">▧</div>
                    <div class="printer-type">{{ $printer->technology }}</div>
                    <h2>{{ $printer->name }}</h2>
                    <p class="comparison-description">{{ $printer->description }}</p>
                    <dl class="comparison-specs">
                        <div><dt data-i18n="buildVolume">Build volume</dt><dd>{{ $printer->build_volume }}</dd></div>
                        <div><dt data-i18n="compatibility">Compatibility</dt><dd class="fit-status"><span>✓</span> <span data-i18n="fitsSetup">Fits this setup</span></dd></div>
                        <div><dt data-i18n="estimatedTime">Estimated time</dt><dd><span data-printer-time="{{ $printer->id }}">{{ intdiv($printer->estimated_print_minutes, 60) }}h {{ $printer->estimated_print_minutes % 60 }}m</span></dd></div>
                        <div><dt data-i18n="estimatedPrint">Estimated print</dt><dd id="comparison-price-{{ $printer->id }}">{{ $regionConfig->first()['currency'] }} {{ $regionConfig->first()['prices'][$printer->material_code] }}</dd></div>
                    </dl>
                    <button class="button button-secondary comparison-select" type="button" data-select-printer="{{ $printer->id }}"><span data-i18n="usePrinter">Use this printer</span><span>→</span></button>
                </article>
            @endforeach
        </div>
    </section>
@endsection
