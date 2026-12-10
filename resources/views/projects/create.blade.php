@extends('layouts.app')

@section('title', 'Create Project Page')

<style>
    .form-card {
        width: 100%;
        max-width: 664px;
        background-color: #ffffff;
        padding: 32px;
        margin: 0;
        box-shadow: 0 4px 12px black;
        border: 1px dashed;
        border-radius: 10px;
    }

    .form-title {
        font-size: 25px;
        font-weight: 600;
        color: #111827;
        margin-top: 0;
        margin-bottom: 18px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f3f4f6;
    }

    .project-form {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 10px;
        flex: 1;
    }

    .form-row {
        display: flex;
        gap: 16px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 12px 14px;
        font-size: 15px;
        font-family: inherit;
        color: #111827;
        background-color: #f9fafb;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        box-sizing: border-box;
        transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s;
    }

    .form-group textarea {
        resize: vertical;
    }


    .form-action {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 11px;
        margin-top: 8px;
    }

    .error-text {
        font-size: 14px;
        color: #dc2626;
        margin-top: 2px;
    }

    button {
        padding: 10px;
        text-align: center;
        border-radius: 10px;
    }
</style>

@section('content')

    <div class="form-card">
        <h1 class="form-title">Create New Project</h1>

        <form action="{{ route('projects.store') }}" method="post" class="project-form">

            @csrf

            <div class="form-group">
                <label for="name">Project Name : </label>
                <input type="text" name="name" value="{{ old('name') }}" />
                @error('name')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="description">Project Description : </label>
                <textarea name="description">{{ old('description') }}</textarea>
                @error('description')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Project Status : </label>
                <select name="status">
                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
                @error('status')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="start_date">Start Date: </label>
                    <input type="date" name="start_date" value="{{ old('start_date') }}" />
                    @error('start_date')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="end_date">End Date: </label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" />
                    @error('end_date')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-action">
                <button type="submit">Create Project</button>
            </div>
        </form>
    </div>

@endsection