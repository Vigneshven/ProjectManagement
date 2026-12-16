@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <div class="form-container">
        <h1>Create Account</h1>
        <form action="{{ route('register')}}" method="post">
            @csrf
            <div>
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{old('name')}}" />
                @error('name')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{old('email')}}" />
                @error('email')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" />
                @error('password')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" />
                @error('password_confirmation')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <button type="submit">Register</button>
            <p>If you already have a account!
                <span>
                    <a href="{{route('login')}}">Login here</a>
                </span>
            </p>
        </form>
    </div>

@endsection