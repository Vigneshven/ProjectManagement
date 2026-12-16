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
                <input type="password" id="password" name="password" />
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