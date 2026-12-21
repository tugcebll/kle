
@extends('layouts.app')

@section('title', 'Kayıt Ol | KLE')

@section('content')

    <div class="form-card">
        <h1>Kayıt Ol</h1>

        @if (session('success'))
            <p class="message-success">{{ session('success') }}</p>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="full_name">Ad Soyad:</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="{{ old('full_name') }}"
                    required
                >

                @error('full_name')
                    <p class="message-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">E-posta:</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                >

                @error('email')
                    <p class="message-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Şifre:</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                >

                @error('password')
                    <p class="message-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Şifre Tekrarı:</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                >

                @error('password_confirmation')
                    <p class="message-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Kayıt Ol</button>
        </form>

        <p>Zaten hesabın var mı? <a href="{{ route('login') }}">Giriş Yap</a></p>
    </div>

@endsection
