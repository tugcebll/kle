
@extends('layouts.app')

@section('title', 'Ana Sayfa | KLE')

@section('content')
    <div class="home-container">
        <div class="home-content">
            <h1>KLE Ürün Yönetim Sistemi</h1>

            <p>
                Hoş geldiniz! Ürünlerinizi kolayca görüntüleyebilir,
                ekleyebilir ve yönetebilirsiniz.
            </p>

            <a href="{{ route('products.index') }}" class="home-button">
                Ürünleri Gör
            </a>
        </div>
    </div>
@endsection
