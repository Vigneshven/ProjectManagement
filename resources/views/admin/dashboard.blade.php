@extends('layouts.app')

@section('title', 'Admin')

@section('content')
    <div class="page">
        <div class="card">
            <h1 class="title">Project Report Dashboard</h1>
            <form action="{{ route('admin.generate-reports') }}" method="post" class="form">
                @csrf

                <h2 class="subtitle">Select Projects</h2>

                @if (session('success'))
                    <div class="success-message">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="error-message">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="project-list">
                    @foreach ($projects as $project)
                        <label class="project-item">
                            <input type="checkbox" name="projects[]" value="{{ $project->id }}">
                            <span>{{ $project->name }}</span>
                        </label>
                    @endforeach
                </div>

                <button type="submit" class="btn-submit">Generate Selected Reports</button>
            </form>

            <div class="reports-section">
                <h2 class="subtitle">Generated Reports</h2>

                @forelse ($reports as $report)
                    <div class="generate-report-row">
                        <div>
                            <span class="report-name">{{ $report['project_name'] }}</span>
                            <small>
                                {{ date('d-m-Y H:i:s', $report['generated_at']) }}
                            </small>
                        </div>
                        <a href="{{ route('admin.reports.view', $report['filename']) }}" class="btn-view-link">View</a>
                    </div>
                @empty
                    <p class="empty-text">No reports generated yet</p>
                @endforelse
            </div>
            <div class="reports-section" data-report-queue data-stream-url="{{ route('admin.reports.stream') }}">
                <h2>Reports Queue</h2>

                @forelse ($batches as $batch)
                    <div class="report-row" data-batch-id="{{$batch->id}}">
                        <div class="report-info">
                            <div class="report-name">
                                {{ $batch->name }}
                            </div>

                            <small>
                                Total: {{ $batch->total_jobs }} |
                                Pending: {{ $batch->pending_jobs }} |
                                Failed: {{ $batch->failed_jobs }}
                            </small>
                        </div>
                        <div>
                            <span class="batch-status {{ strtolower($batch->status) }}" data-batch-status>
                                {{ $batch->status }}
                            </span>
                        </div>
                        <div class="report-progress">
                            <div class="progress-container">
                                <div class="progress-bar" data-batch-progress-bar style="width: {{ $batch->progress }}%">
                                </div>
                            </div>
                            <small data-batch-progress-label>{{ $batch->progress }}% completed</small>
                        </div>
                    </div>
                @empty
                    <p class="empty-text">No report batches found.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/stream/report-queue.js')
@endpush