@extends('layouts.layerlab')

@section('content')
        <section class="hero panel" aria-labelledby="hero-title">
            <div class="hero-copy">
                <div class="eyebrow"><span class="sparkle">✦</span> <span data-i18n="heroEyebrow">THE ALL-IN-ONE 3D PRINTING STUDIO</span></div>
                <h1 id="hero-title"><span data-i18n="heroTitleOne">Build it in 3D.</span><br><span class="accent-text" data-i18n="heroTitleTwo">Make it real.</span></h1>
                <p class="hero-description" data-i18n="heroDescription">From your first sketch to your next print, LayerLab brings design, printer comparison, and ordering into one workspace.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="{{ route('workspace') }}"><span data-i18n="openWorkspace">Open workspace</span> <span aria-hidden="true">→</span></a>
                    <a class="button button-secondary" href="{{ route('models') }}"><span aria-hidden="true">▦</span> <span data-i18n="exploreModels">Explore models</span></a>
                </div>
                <div class="hero-proof"><span class="status-dot"></span><span data-i18n="heroProof">Designed for makers, wherever you print.</span></div>
            </div>
            <div class="hero-visual">
                <div class="preview-frame">
                    <div class="preview-label"><span class="status-dot"></span><span data-i18n="previewModel">Preview model</span></div>
                    <svg class="benchy-art" viewBox="0 0 700 460" role="img" aria-labelledby="benchy-title">
                        <title id="benchy-title">A lime-green 3D printed Benchy model</title>
                        <defs>
                            <linearGradient id="hull" x1="0" x2="1" y1="0" y2="1"><stop offset="0" stop-color="#d5ff64"/><stop offset="1" stop-color="#8fbd31"/></linearGradient>
                            <linearGradient id="deck" x1="0" x2="1"><stop stop-color="#d4ff65"/><stop offset="1" stop-color="#a7db42"/></linearGradient>
                            <pattern id="layers" width="7" height="7" patternUnits="userSpaceOnUse"><path d="M0 6.5h7" stroke="#799a35" stroke-opacity=".27" stroke-width=".7"/></pattern>
                        </defs>
                        <ellipse cx="360" cy="359" rx="227" ry="33" fill="#06060a" opacity=".36"/>
                        <path d="m162 257 98-59 274 34 58 51-30 81-71 41-246-31-65-57-18-60Z" fill="url(#hull)" stroke="#d9ff76" stroke-width="3"/>
                        <path d="m162 257 93 47 248 38 59-59-30 81-71 41-246-31-65-57-18-60Z" fill="#a2d83c"/>
                        <path d="m162 257 98-59 274 34 58 51-70 63-267-40-93-49Z" fill="#c6f257"/>
                        <path d="m162 257 98-59 274 34 58 51-70 63-267-40-93-49Z" fill="url(#layers)" opacity=".55"/>
                        <path d="m236 235 85-54 180 23-45 53-179-22-41 24Z" fill="url(#deck)" stroke="#e0ff7b" stroke-width="2"/>
                        <path d="m277 196 0-100 117-47 123 61 0 100-42 45-3-79-137-22-1 75-36 17v-83l-21 13Z" fill="#b9ed50" stroke="#dcff7a" stroke-width="3"/>
                        <path d="m277 96 114-68 126 62-123 68-117-62Z" fill="#d0fa60"/>
                        <path d="m394 158 123-68v110l-42 45-3-79-78-8Z" fill="#91c138"/>
                        <path d="M318 119v86l20 3v-82l56 8v77l20-12v-67l-96-13Z" fill="#273018"/>
                        <path d="M318 119v86l20 3v-82l56 8v77l20-12v-67l-96-13Z" fill="url(#layers)" opacity=".45"/>
                        <path d="m365 54 1-30 41-10 42 21-1 31-41 20-42-21V54Z" fill="#a9dc45"/>
                        <ellipse cx="408" cy="25" rx="42" ry="17" fill="#d6ff67"/>
                        <path d="m236 235 41-24v18l-38 23-3-17Z" fill="#8fb934"/>
                    </svg>
                    <div class="model-stamp"><span data-i18n="sampleModel">SAMPLE MODEL / 01</span><strong>3DBenchy</strong></div>
                    <div class="preview-coordinates">X 220.0&nbsp;&nbsp; Y 185.0&nbsp;&nbsp; Z 160.0 mm</div>
                </div>
            </div>
        </section>

        <section class="toolkit-section" aria-labelledby="toolkit-title">
            <div class="section-heading">
                <div class="section-kicker"><span class="kicker-dot"></span><span data-i18n="toolkitEyebrow">THE TOOLKIT</span></div>
                <h2 id="toolkit-title" data-i18n="toolkitTitle">Everything you need to make.</h2>
                <p data-i18n="toolkitDescription">Pick a starting point and take your idea one layer further.</p>
            </div>
            <div class="tool-grid">
                <a class="tool-card" href="{{ route('workspace') }}"><span class="tool-icon">⬡</span><span class="card-arrow">↗</span><h3 data-i18n="toolDesignTitle">Design in 3D</h3><p data-i18n="toolDesignText">Import, edit, and export STL models with a live preview.</p></a>
                <a class="tool-card" href="{{ route('printers') }}"><span class="tool-icon">▧</span><span class="card-arrow">↗</span><h3 data-i18n="toolPrinterTitle">Find the right printer</h3><p data-i18n="toolPrinterText">Compare model fit, print time, and cost before you commit.</p></a>
                <a class="tool-card" href="{{ route('guide') }}"><span class="tool-icon">▤</span><span class="card-arrow">↗</span><h3 data-i18n="toolGuideTitle">Learn the basics</h3><p data-i18n="toolGuideText">Follow practical guides from model prep to your first layer.</p></a>
                <a class="tool-card" href="{{ route('home') }}#pricing"><span class="tool-icon">▣</span><span class="card-arrow">↗</span><h3 data-i18n="toolQuoteTitle">Get a print quote</h3><p data-i18n="toolQuoteText">Review regional pricing and shipping, then request a quote.</p></a>
            </div>
        </section>

        <section class="workspace-section content-section" id="workspace">
            <div class="section-heading section-heading-row">
                <div><div class="section-kicker"><span class="kicker-dot"></span><span data-i18n="workspaceEyebrow">YOUR DIGITAL WORKBENCH</span></div><h2 data-i18n="workspaceTitle">Make room for your next idea.</h2><p data-i18n="workspaceDescription">Bring a model in, check its dimensions, and get it ready for the real world.</p></div>
                <a class="button button-secondary" href="{{ route('workspace') }}"><span data-i18n="launchWorkspace">Launch workspace</span> <span aria-hidden="true">↗</span></a>
            </div>
            <div class="workspace-preview panel">
                <div class="workspace-toolbar"><span class="window-dots"><i></i><i></i><i></i></span><span class="toolbar-file">untitled-project.stl</span><span class="toolbar-units">MM <span>⌄</span></span><button class="toolbar-save" type="button" data-open-dialog="order-dialog">Prepare to print <span>→</span></button></div>
                <div class="workspace-canvas">
                    <div class="axis-label axis-x">X</div><div class="axis-label axis-y">Y</div><div class="axis-label axis-z">Z</div>
                    <div class="workspace-model"><svg viewBox="0 0 160 150" aria-hidden="true"><path d="m25 94 52-31 60 11v26l-52 30-60-12V94Z" fill="#8d74cc"/><path d="m25 94 52-31 60 11-52 32-60-12Z" fill="#b59be9"/><path d="m85 106 52-32v26l-52 30v-24Z" fill="#6a559e"/><path d="m48 83 30-18v19L48 103V83Zm40-24 18-11 19 11-19 11-18-11Z" fill="#d4c6ff"/></svg><span class="model-dimension">68.4 mm</span></div>
                    <div class="canvas-coordinates">X 0.00&nbsp;&nbsp; Y 0.00&nbsp;&nbsp; Z 0.00</div>
                </div>
                <div class="workspace-status"><span><span class="status-dot"></span> <span data-i18n="workspaceReady">Workspace ready</span></span><span>STL · 3MF · OBJ</span><span data-i18n="workspaceHint">Your files stay on your device in this demo.</span></div>
            </div>
        </section>

        <section class="content-section model-section" id="models">
            <div class="section-heading section-heading-row">
                <div><div class="section-kicker"><span class="kicker-dot"></span><span data-i18n="libraryEyebrow">THE MODEL LIBRARY</span></div><h2 data-i18n="libraryTitle">Good ideas, ready to print.</h2><p data-i18n="libraryDescription">Explore a few maker favorites to get your next project moving.</p></div>
                <a class="text-link" href="{{ route('models') }}"><span data-i18n="browseLibrary">Browse all models</span> <span>→</span></a>
            </div>
            <div class="model-grid">
                @foreach ($models as $model)
                    <article class="model-card panel">
                        <div class="model-thumbnail {{ ['thumbnail-benchy', 'thumbnail-vase', 'thumbnail-gear', 'thumbnail-stand'][$loop->index % 4] }}">
                            @if ($loop->first)
                                <span class="mini-benchy">▰</span>
                            @elseif ($loop->iteration === 2)
                                <div class="mini-vase"></div>
                            @elseif ($loop->iteration === 3)
                                <div class="mini-gear">⚙</div>
                            @else
                                <div class="mini-planter"></div>
                            @endif
                            <span class="model-tag">{{ strtoupper($model->category) }}</span>
                        </div>
                        <div class="model-card-copy">
                            <div>
                                <h3>{{ $model->name }}</h3>
                                <p>{{ $model->category }} · {{ intdiv($model->estimated_print_minutes, 60) }} h {{ $model->estimated_print_minutes % 60 }} min</p>
                            </div>
                            <button class="model-add" type="button" data-order-model="{{ $model->id }}" aria-label="Get a quote for {{ $model->name }}">↗</button>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="pricing-section content-section" id="pricing">
            <div class="pricing-copy"><div class="section-kicker"><span class="kicker-dot"></span><span data-i18n="pricingEyebrow">MADE FOR YOUR REGION</span></div><h2 data-i18n="pricingTitle">A local price, from the first layer.</h2><p data-i18n="pricingDescription">Choose where you’re printing to see an indicative starting price in your local currency. Final quotes depend on material, size, and delivery.</p><div class="pricing-region"><span class="region-pin">◎</span><span id="region-name">United States</span><span class="region-divider">·</span><span id="currency-code">USD</span></div></div>
            <div class="price-card panel"><div class="price-card-label" data-i18n="startingAt">STARTING AT</div><div class="price-value" id="starting-price">$8.00</div><div class="price-unit" data-i18n="perStandardPrint">per standard PLA print</div><div class="price-divider"></div><div class="price-includes"><span>✓</span><span data-i18n="priceIncludes">Basic print prep included</span></div><button class="button button-primary price-cta" type="button" data-open-dialog="order-dialog"><span data-i18n="calculateQuote">Calculate a quote</span> <span>→</span></button><p class="price-disclaimer" data-i18n="priceDisclaimer">Estimate only. Shipping and local taxes may apply.</p></div>
        </section>

        <section class="content-section printer-section" id="printers">
            <div class="section-heading"><div class="section-kicker"><span class="kicker-dot"></span><span data-i18n="printerEyebrow">PICK YOUR PROCESS</span></div><h2 data-i18n="printerTitle">The right machine changes everything.</h2><p data-i18n="printerDescription">A quick look at popular ways to bring a model to life.</p></div>
            <div class="printer-grid">
                <article class="printer-card panel"><div class="printer-symbol">▧</div><div class="printer-type">FDM · FILAMENT</div><h3>Creality Ender-3 V3 SE</h3><p data-i18n="printerFdm">A versatile, approachable choice for everyday prototypes and useful parts.</p><div class="printer-meta"><span>220 × 220 × 250 mm</span><span class="printer-rating">★ 4.7</span></div><div class="printer-cost"><span data-i18n="from">From</span> <strong id="printer-price-fdm">$8</strong> <span data-i18n="perPrint">/ print</span></div></article>
                <article class="printer-card panel"><div class="printer-symbol resin-symbol">◈</div><div class="printer-type">MSLA · RESIN</div><h3>Elegoo Mars 5 Ultra</h3><p data-i18n="printerResin">Fine details and smooth surfaces for miniatures, jewelry, and intricate models.</p><div class="printer-meta"><span>153 × 78 × 165 mm</span><span class="printer-rating">★ 4.8</span></div><div class="printer-cost"><span data-i18n="from">From</span> <strong id="printer-price-resin">$14</strong> <span data-i18n="perPrint">/ print</span></div></article>
                <article class="printer-card panel"><div class="printer-symbol filament-symbol">◎</div><div class="printer-type">SLS · POWDER</div><h3>Formlabs Fuse 1+ 30W</h3><p data-i18n="printerSls">Strong, functional nylon parts with excellent detail and no support structures.</p><div class="printer-meta"><span>165 × 165 × 300 mm</span><span class="printer-rating">★ 4.9</span></div><div class="printer-cost"><span data-i18n="from">From</span> <strong id="printer-price-sls">$22</strong> <span data-i18n="perPrint">/ print</span></div></article>
            </div>
        </section>

        <section class="guide-section content-section" id="guide">
            <div class="guide-callout panel"><div class="guide-icon">✳</div><div><div class="section-kicker"><span class="kicker-dot"></span><span data-i18n="guideEyebrow">FIRST PRINT, NO GUESSWORK</span></div><h2 data-i18n="guideTitle">Every great print starts with one good layer.</h2><p data-i18n="guideDescription">Learn the essentials: choose a material, orient your model, and get clean results.</p></div><a class="button button-secondary" href="#workspace"><span data-i18n="readPrintGuide">Read the print guide</span> <span>→</span></a></div>
        </section>
@endsection
