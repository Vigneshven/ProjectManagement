@extends('layouts.auth')

@section('title', 'login')

@section('content')
    <div class="form-container">
        <h1>Login Account</h1>
        <form action="{{ route('login')}}" method="post">
            @csrf
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{old('email')}}" />
                @error('email')
                    <small>{{ $message }}</small>
                @enderror
            </div>
            <div>
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" class="password-field"
                        placeholder="Enter password">
                    <button type="button" id="toggle-password" class="toggle-btn">
                        <x-heroicon-o-eye id="icon-eye" class="eye-icon" />
                        <x-heroicon-o-eye-slash id="icon-eye-slash" class="eye-icon hidden" />
                    </button>
                </div>

                @error('password')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <button type="submit">Login</button>
            <p>Create a Account
                <span>
                    <a href="{{route('register')}}">Click Here</a>
                </span>
            </p>
        </form>
    </div>

@endsection

@push('scripts')
    @vite('resources/js/auth.js')
@endpush