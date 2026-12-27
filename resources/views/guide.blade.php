@extends('layouts.layerlab')

@section('title', 'LayerLab — 3D Print Guide')
@section('content')
    <section class="guide-page">
        <div class="guide-content">
            <div class="section-kicker"><span class="kicker-dot"></span><span data-i18n="guidePageEyebrow">LEARN BY MAKING</span></div>
            <h1><span data-i18n="guidePageTitle">3D Print Guide</span><span class="accent-text">.</span></h1>
            <p class="guide-intro" data-i18n="guidePageDescription">From your first STL to the first layer on your print bed.</p>

            <div class="guide-steps">
                <details class="guide-step panel" open>
                    <summary><span class="guide-step-icon">⬡</span><strong data-i18n="guideStepOne">Get your model ready</strong><span class="guide-time">4 min</span><span class="guide-chevron">⌄</span></summary>
                    <div class="guide-step-content">
                        <ol>
                            <li data-i18n="guideOneTipOne">Open the sample or import an ASCII or binary STL. LayerLab treats STL coordinates as millimeters and previews the file locally.</li>
                            <li data-i18n="guideOneTipTwo">Drag to orbit and use the zoom controls to inspect your model. The preview does not edit model geometry.</li>
                            <li data-i18n="guideOneTipThree">For an imported model, check for holes, self-intersections, and thin walls in your slicer. The workspace does not repair meshes.</li>
                        </ol>
                    </div>
                </details>
                <details class="guide-step panel">
                    <summary><span class="guide-step-icon">▧</span><strong data-i18n="guideStepTwo">Choose a material and printer</strong><span class="guide-time">5 min</span><span class="guide-chevron">⌄</span></summary>
                    <div class="guide-step-content">
                        <ol>
                            <li data-i18n="guideTwoTipOne">PLA is a friendly starting point for decorative objects and everyday prototypes.</li>
                            <li data-i18n="guideTwoTipTwo">Check the build volume before sending a model. Larger parts may need to be rotated or split.</li>
                            <li data-i18n="guideTwoTipThree">PETG is a tougher filament; resin is useful for fine detail; nylon suits functional parts.</li>
                        </ol>
                    </div>
                </details>
                <details class="guide-step panel">
                    <summary><span class="guide-step-icon">▤</span><strong data-i18n="guideStepThree">Slice and print a first layer</strong><span class="guide-time">6 min</span><span class="guide-chevron">⌄</span></summary>
                    <div class="guide-step-content">
                        <ol>
                            <li data-i18n="guideThreeTipOne">Open your print-ready STL in your printer’s slicer to generate toolpaths.</li>
                            <li data-i18n="guideThreeTipTwo">Use your filament manufacturer’s temperature range and your printer’s material profile.</li>
                            <li data-i18n="guideThreeTipThree">Watch the first layer: it should adhere evenly without gaps or excessive nozzle drag.</li>
                        </ol>
                    </div>
                </details>
            </div>
            <a class="button button-primary guide-launch" href="{{ route('workspace') }}"><span data-i18n="tryWorkspace">Try it in the workspace</span><span>→</span></a>
        </div>
    </section>
@endsection
