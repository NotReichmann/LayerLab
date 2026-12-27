@extends('layouts.layerlab')

@section('title', 'LayerLab — Print Workspace')
@section('page-class', 'workspace-page')

@section('content')
    <div class="page-heading workspace-heading">
        <div>
            <div class="section-kicker"><span class="kicker-dot"></span><span data-i18n="workspacePageEyebrow">YOUR 3D PRINTING TOOLKIT</span></div>
            <h1><span data-i18n="workspacePageTitle">Print Workspace</span><span class="accent-text">.</span></h1>
            <p data-i18n="workspacePageDescription">Design, preview, and prepare your next 3D print.</p>
        </div>
        <div class="workspace-page-actions">
            <button class="button button-secondary" id="export-stl" type="button" disabled><span>⇩</span><span data-i18n="exportStl">Export STL</span></button>
            <button class="button button-primary" type="button" data-open-dialog="workspace-dialog"><span>↑</span><span data-i18n="importModel">Import model</span></button>
        </div>
    </div>

    <div class="editor-panel panel">
        <div class="editor-toolbar">
            <span class="editor-file-icon">⬡</span>
            <strong id="workspace-file-name">3DBenchy.stl</strong>
            <span class="file-type-badge">STL</span>
            <div class="editor-view-tabs" role="group" aria-label="Model display mode">
                <button class="active" type="button" data-view-mode="solid" data-i18n="solidView">Solid</button>
                <button type="button" data-view-mode="wireframe" data-i18n="wireframeView">Wireframe</button>
            </div>
        </div>
        <div class="editor-layout">
            <div class="editor-viewport" id="editor-viewport" role="region" aria-label="Interactive 3D model viewport">
                <div class="viewport-perspective" data-i18n="perspective">PERSPECTIVE</div>
                <div class="viewport-grid"></div>
                <div class="viewport-axis"><span>X</span><span>Y</span><span>Z</span></div>
                <svg class="viewport-benchy" viewBox="0 0 700 460" role="img" aria-label="3DBenchy model preview">
                    <defs><linearGradient id="workspaceHull" x1="0" x2="1" y1="0" y2="1"><stop offset="0" stop-color="#d5ff64"/><stop offset="1" stop-color="#8fbd31"/></linearGradient></defs>
                    <ellipse cx="360" cy="359" rx="227" ry="33" fill="#06060a" opacity=".36"/>
                    <path d="m162 257 98-59 274 34 58 51-30 81-71 41-246-31-65-57-18-60Z" fill="url(#workspaceHull)" stroke="#d9ff76" stroke-width="3"/>
                    <path d="m162 257 93 47 248 38 59-59-30 81-71 41-246-31-65-57-18-60Z" fill="#a2d83c"/>
                    <path d="m162 257 98-59 274 34 58 51-70 63-267-40-93-49Z" fill="#c6f257"/>
                    <path d="m236 235 85-54 180 23-45 53-179-22-41 24Z" fill="#d2f860" stroke="#e0ff7b" stroke-width="2"/>
                    <path d="m277 196 0-100 117-47 123 61 0 100-42 45-3-79-137-22-1 75-36 17v-83l-21 13Z" fill="#b9ed50" stroke="#dcff7a" stroke-width="3"/>
                    <path d="m277 96 114-68 126 62-123 68-117-62Z" fill="#d0fa60"/>
                    <path d="m394 158 123-68v110l-42 45-3-79-78-8Z" fill="#91c138"/>
                    <path d="M318 119v86l20 3v-82l56 8v77l20-12v-67l-96-13Z" fill="#273018"/>
                    <path d="m365 54 1-30 41-10 42 21-1 31-41 20-42-21V54Z" fill="#a9dc45"/>
                    <ellipse cx="408" cy="25" rx="42" ry="17" fill="#d6ff67"/>
                </svg>
                <canvas class="stl-preview" id="stl-preview" aria-label="Imported STL model preview" hidden></canvas>
                <div class="viewport-helper"><span>✦</span><span data-i18n="workspaceImportHint">Import a model to preview it in your workspace.</span></div>
                <div class="viewport-controls">
                    <button type="button" aria-label="Zoom out">−</button>
                    <button type="button" aria-label="Zoom in">+</button>
                    <button type="button" aria-label="Rotate left">↶</button>
                    <button type="button" aria-label="Rotate right">↷</button>
                    <button type="button" aria-label="Reset view">⌖</button>
                    <button type="button" aria-label="Fit model">⠿</button>
                </div>
                <div class="viewport-dimensions">62.0 × 30.0 × 46.0 mm</div>
            </div>
            <aside class="print-setup">
                <h2><span>▧</span><span data-i18n="printSetup">Print Setup</span></h2>
                <label for="workspace-printer" data-i18n="printerLabel">Printer</label>
                <select id="workspace-printer" class="dialog-select">
                    @foreach ($printers as $printer)
                        <option value="{{ $printer->id }}">{{ $printer->name }}</option>
                    @endforeach
                </select>
                <label for="workspace-material" data-i18n="materialLabel">Material</label>
                <select id="workspace-material" class="dialog-select">
                    <option value="pla">PLA · Easy to print</option>
                    <option value="petg">PETG · Durable</option>
                    <option value="resin">Resin · High detail</option>
                    <option value="nylon">Nylon · Strong</option>
                </select>
                <fieldset class="filament-picker">
                    <legend data-i18n="filamentColor">Filament color</legend>
                    <button class="color-chip selected" type="button" data-filament-color="#c9f65a" aria-label="Lime filament"></button>
                    <button class="color-chip purple-chip" type="button" data-filament-color="#a98ae9" aria-label="Purple filament"></button>
                    <button class="color-chip blue-chip" type="button" data-filament-color="#66c9ef" aria-label="Blue filament"></button>
                    <button class="color-chip orange-chip" type="button" data-filament-color="#f29c6b" aria-label="Orange filament"></button>
                    <button class="color-chip white-chip" type="button" data-filament-color="#f3f0fa" aria-label="White filament"></button>
                </fieldset>
                <label for="workspace-layer-height" data-i18n="layerHeight">Layer height</label>
                <select id="workspace-layer-height" class="dialog-select">
                    <option value="0.12">0.12 mm · Fine</option>
                    <option value="0.2" selected>0.20 mm · Standard</option>
                    <option value="0.28">0.28 mm · Draft</option>
                </select>
                <div class="infill-label"><label for="workspace-infill" data-i18n="infillDensity">Infill density</label><output id="infill-value">20%</output></div>
                <input class="infill-slider" id="workspace-infill" type="range" min="5" max="100" step="5" value="20">
                <div class="print-estimate">
                    <div><span data-i18n="estimatedPrint">Estimated print</span><strong id="workspace-price">$8.00</strong></div>
                    <small><span id="workspace-time">1h 29m</span><span>·</span><span id="workspace-weight">14 g</span></small>
                </div>
                <button class="button button-primary workspace-order" type="button" data-order-model="{{ $models->firstWhere('slug', '3dbenchy')?->id }}"><span>▣</span><span data-i18n="orderThisPrint">Order this print</span><span>→</span></button>
                <p class="workspace-estimate-note" data-i18n="workspaceEstimateNote">Estimate uses regional starting rates; final provider quote may vary.</p>
            </aside>
        </div>
        <div class="editor-status"><span><span class="status-dot"></span><span data-i18n="printerFits">Fits selected printer</span></span><span>62.0 × 30.0 × 46.0 mm</span></div>
    </div>

    <section class="content-section workspace-library-preview">
        <div class="section-heading section-heading-row">
            <div><div class="section-kicker"><span class="kicker-dot"></span><span data-i18n="libraryEyebrow">THE MODEL LIBRARY</span></div><h2 data-i18n="readyToMake">Ready to make.</h2><p data-i18n="workspaceLibraryDescription">Start with a print-ready example and make it your own.</p></div>
            <a class="button button-secondary" href="{{ route('models') }}"><span data-i18n="browseLibrary">Browse library</span><span>→</span></a>
        </div>
        <div class="workspace-library-strip">
            @foreach ($models->take(4) as $model)
                <button class="workspace-library-item" type="button" data-model-select="{{ $model->id }}">
                    <span class="library-item-icon">{{ ['▰', '◉', '⚙', '⌑'][$loop->index % 4] }}</span>
                    <span><strong>{{ $model->name }}</strong><small>{{ strtoupper($model->category) }}</small></span>
                    <span class="card-arrow">↗</span>
                </button>
            @endforeach
        </div>
    </section>
@endsection
