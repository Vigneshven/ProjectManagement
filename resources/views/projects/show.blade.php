@extends('layouts.app')

@section('title', 'Project Details Page')

<style>
</style>


@section('content')

    <div class="details-card">
        <div class="details-header">
            <h1 class="details-title">Project Details</h1>
            <h3 class="detail-status">STATUS :
                {{ str_replace('In-progress', 'In-Progress', ucwords(str_replace('_', '-', $project->status))) }}</h3>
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