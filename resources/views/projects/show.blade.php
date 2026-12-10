@extends('layouts.app')

@section('title', 'Project Details Page')

<style>
    .details-card {
        width: 100%;
        max-width: 640px;
        margin: 0 auto;
        background: #ffffff;
        padding: 32px;
        border-radius: 10px;
        box-shadow: 0 4px 12px black;
        border: 1px dashed;
    }

    .details-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 16px;
        margin-bottom: 25px;
        border-bottom: 1px solid pink;
    }

    .details-title {
        font-size: 24px;
        font-weight: 600;
        color: black;
        margin: 0;
    }

    .detail-status {
        text-transform: uppercase;
    }

    .details-body {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .detail-item {
        flex: 1;
    }

    .detail-label {
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: black;
        margin-bottom: 0.3rem;
    }

    .detail-value {
        font-size: 16px;
        color: darkmagenta;
        margin: 0;
        line-height: 1.5;
    }

    .detail-row {
        display: flex;
        gap: 32px;
    }

    .btn-back {
        text-decoration: none;
        background-color: #04a399;
        border-radius: 10px;
        color: white;
        padding: 9px;
    }

    .details-footer {
        display: flex;
        justify-content: end;
        align-items: center;
        margin-top: 32px;
        padding-top: 20px;
        border-top: 1px solid pink;
    }
</style>


@section('content')

    <div class="details-card">
        <div class="details-header">
            <h1 class="details-title">Project Details</h1>
            <h3 class="detail-status">STATUS : {{ $project->status }}</h3>
        </div>

        <div class="details-body">
            <div class="detail-item">
                <span class="detail-label">Project Name</span>
                <p class="detail-value">{{ $project->name }}</p>
            </div>

            <div class="detail-item">
                <span class="detail-label">Project Description</span>
                <p class="detail-value">{{ $project->description }}</p>
            </div>

            <div class="detail-row">
                <div class="detail-item">
                    <span class="detail-label">Project Start Date</span>
                    <p class="detail-value">{{ $project->start_date }}</p>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Project End Date</span>
                    <p class="detail-value">{{ $project->end_date }}</p>
                </div>

            </div>
            <div class="details-footer"><a href="{{ route('projects.index') }}" class="btn-back">Back To Projects</a></div>

        </div>
    </div>

@endsection