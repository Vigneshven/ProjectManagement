@extends('layouts.error')

@section('title', 'Access Denied')

@section('content')
    <div class="error-card">
        <span class="error-code">403</span>
        <h1>Access Denied</h1>
        <p>You don't have permission to access this project.</p>
        <a href="{{ route('projects.index') }}" class="error-home-btn">Back to Projects</a>
    </div>
@endsection