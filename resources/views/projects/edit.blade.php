@extends('layouts.app')

@section('title', 'Edit Project Page')

@section('content')

    <div class="form-card">
        <h1 class="form-title">Edit Project Details</h1>

        <form action="{{ route('projects.update', $project->id) }}" method="post" class="project-form"enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Project Name</label>
                <input type="text" name="name" value="{{ old('name', $project->name) }}" />
                @error('name')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="description">Project Description</label>
                <textarea name="description">{{ old('description', $project->description) }}</textarea>
                @error('description')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="status">Project Status : </label>
                <select name="status">
                    <option value="pending" {{ old('status', $project->status) == 'pending' ? 'selected' : '' }}>Pending
                    </option>
                    <option value="in_progress" {{ old('status', $project->status) == 'in_progress' ? 'selected' : '' }}>In
                        Progress
                    </option>
                    <option value="completed" {{ old('status', $project->status) == 'completed' ? 'selected' : '' }}>Completed
                    </option>
                </select>
                @error('status')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
            @if (auth()->user()->role === 'admin')
                <div class="form-group">
                    <label for="users">Assign Users:</label>
                    <select name="users[]" id="users" multiple>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ in_array($user->id, old('users', $selectedUsers)) ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('users')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                    @error('users.*')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>
            @endif
            <div class="form-group">
                <label for="budget">Project Budget: </label>
                <input type="number" name="budget"
                    value="{{ old('budget', $project->budget) }}" />
                @error('budget')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="start_date">Start Date: </label>
                    <input type="date" name="start_date"
                        value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}" />
                    @error('start_date')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="end_date">End Date: </label>
                    <input type="date" name="end_date"
                        value="{{ old('end_date', $project->end_date?->format('Y-m-d')) }}" />
                    @error('end_date')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="form-group">
                   <label for="github_repo">GitHub Repository</label>

                   <select name="github_repo" id="github_repo">
                   <option value="">No GitHub repository</option>

                   @foreach ($githubRepositories as $repo)
                   <option
                    value="{{ $repo['url'] }}"
                    {{ old('github_repo', $project->github_repo ?? '') === $repo['url'] ? 'selected' : '' }}
                   >
                    {{ $repo['name'] }}
                   </option>
                   @endforeach
                   </select>
               </div>
            <div class="form-group">
                   <label for="document">Replace Project Document:</label>

                   @if ($project->document)
                       <p>
                           Current document:
                           <a href="{{ asset('storage/' . $project->document) }}" target="_blank">
                               View current document
                           </a>
                       </p>
                   @endif

                 <input type="file" name="document" id="document">
             </div>
            <div class="form-action">
                <button type="submit" class="project-btn">Update Project</button>
            </div>
        </form>
    </div>

@endsection