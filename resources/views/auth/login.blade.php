{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.auth')

@section('title', 'Login')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection

@section('content')
    <div class="login-box">
        <h2>Login</h2>

        @if (session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif
        
        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        <form method="post" action="{{ route('login.submit') }}">
            @csrf
            <input type="text" name="username" placeholder="Username" required value="{{ old('username') }}">
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <a href="{{ route('register') }}" style="display: block; text-align: center; margin-top: 15px;">Don't have an account? Register</a>
    </div>
@endsection