@extends('layouts.layerlab')

@section('title', 'LayerLab — Model Library')
@section('content')
    <section class="library-page">
        <div class="page-heading">
            <div class="section-kicker"><span class="kicker-dot"></span><span data-i18n="readyToMake">READY TO MAKE</span></div>
            <h1><span data-i18n="libraryPageTitle">Model Library</span><span class="accent-text">.</span></h1>
            <p data-i18n="libraryPageDescription">Start with a print-ready example and make it your own.</p>
        </div>
        <div class="library-tools">
            <label class="sr-only" for="model-search" data-i18n="searchModels">Search models</label>
            <input id="model-search" type="search" class="dialog-select model-search" data-i18n-placeholder="searchModelsPlaceholder" placeholder="Search models...">
            <div class="filter-chips" role="group" aria-label="Filter models">
                <button class="filter-chip active" type="button" data-model-filter="all" data-i18n="allModels">All models</button>
                <button class="filter-chip" type="button" data-model-filter="calibration" data-i18n="filterCalibration">Calibration</button>
                <button class="filter-chip" type="button" data-model-filter="decor" data-i18n="filterDecor">Decor</button>
                <button class="filter-chip" type="button" data-model-filter="mechanical" data-i18n="filterMechanical">Mechanical</button>
                <button class="filter-chip" type="button" data-model-filter="utility" data-i18n="filterUtility">Utility</button>
            </div>
        </div>
        <div class="library-grid" id="library-grid">
            @foreach ($models as $model)
                <article class="library-card panel" data-model-card data-category="{{ strtolower($model->category) }}" data-name="{{ strtolower($model->name) }}" data-description="{{ strtolower($model->description) }}">
                    <div class="model-thumbnail {{ ['thumbnail-benchy', 'thumbnail-vase', 'thumbnail-gear', 'thumbnail-stand'][$loop->index % 4] }}">
                        @if ($loop->first)
                            <svg class="library-benchy" viewBox="0 0 180 120" aria-hidden="true"><path d="m25 73 37-24 75 13 19 20-15 25-26 8-69-12-18-15-3-15Z" fill="#b9ed50"/><path d="m54 60 2-36 31-14 40 20v33l-14 12-1-24-39-5v21l-19 8V60Z" fill="#c9f65a"/><path d="m56 24 31-14 40 20-40 20-31-15Z" fill="#d8ff72"/><path d="M67 42v27l9 1V47l19 3v24l9-5V44l-37-6Z" fill="#2a311c"/></svg>
                        @elseif ($loop->iteration === 2)
                            <div class="mini-vase"></div>
                        @elseif ($loop->iteration === 3)
                            <div class="mini-gear">⚙</div>
                        @else
                            <div class="mini-planter"></div>
                        @endif
                        <span class="model-tag">{{ strtoupper($model->category) }}</span>
                    </div>
                    <div class="library-card-copy">
                        <div class="library-card-heading"><h2>{{ $model->name }}</h2><span class="library-arrow">↗</span></div>
                        <p>{{ $model->description }}</p>
                        <div class="library-model-meta"><span>{{ intdiv($model->estimated_print_minutes, 60) }}h {{ $model->estimated_print_minutes % 60 }}m</span><span>PLA · STL</span></div>
                        <button class="button button-secondary library-use" type="button" data-order-model="{{ $model->id }}"><span data-i18n="useModel">Use this model</span><span>→</span></button>
                    </div>
                </article>
            @endforeach
        </div>
        <p class="library-empty" id="library-empty" hidden data-i18n="noModels">No models match your search.</p>
    </section>
@endsection
