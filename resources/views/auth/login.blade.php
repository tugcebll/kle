 
@extends('layouts.app')

@section('title', 'Giriş Yap | KLE')

@section('content')

    <div class="form-card">
        <h1>Giriş Yap</h1>

        @if (request()->query('warning') === '1')
            <p class="message-error">Verileri görmek için giriş yapmalısınız.</p>
        @endif

        @if (session('success'))
            <p class="message-success">{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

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

            <button type="submit" class="btn btn-primary">Giriş Yap</button>
        </form>

        <p>Hesabın yok mu? <a href="{{ route('register') }}">Kayıt Ol</a></p>
    </div>

@endsection
