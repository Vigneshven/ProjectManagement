@extends('layouts.error')

@section('title', 'Page Not Found')

@section('content')
    <div class="error-card">
        <span class="error-code">404</span>
        <h1>Page Not Found</h1>
        <p>The page you are looking for does not exist.</p>
        <a href="{{ url('/') }}" class="error-home-btn">Go Back Home</a>
    </div>
@endsection
<!DOCTYPE html>
<html>