@extends('layouts.app')


@section('content')

    <div class="export-container">
        <div class="export-header">
            <h1>Project Export Center</h1>
            <p class="export-subtitle">Select an export format to download all projects.</p>

            <div class="format-list">
                <span>Available formats:</span>
                @foreach ($availableExporters as $exporter)
                    <span class="format-badge">{{ $exporter['format'] }}</span>
                @endforeach
            </div>
        </div>

        <div class="export-options">
            @foreach ($availableExporters as $exporter)
                <div class="export-card">
                    <div class="export-card-header">
                        <h3>{{ $exporter['name'] }}</h3>
                        <span class="format-badge">{{ $exporter['format'] }}</span>
                    </div>

                    <a href="{{ route('admin.projects.export.format', $exporter['format']) }}" class="export-btn">
                        <x-heroicon-o-arrow-down-tray class="export-icon" />
                        Download {{ $exporter['name'] }}
                    </a>
                </div>
            @endforeach
        </div>
    </div>

@endsection