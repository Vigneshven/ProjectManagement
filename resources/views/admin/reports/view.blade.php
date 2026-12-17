@extends('layouts.app')

@section('title', 'Project Reports-View')

@section('content')
    <div class="page">
        <div class="card">
            <h1 class="title">Project Report</h1>
            <h2 class="filename">{{ $filename }}</h2>
            <pre class="pre">{{ $content }}</pre>
        </div>
    </div>
@endsection