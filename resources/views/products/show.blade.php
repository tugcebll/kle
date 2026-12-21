
@extends('layouts.app')

@section('title', 'Ürün Detayı | KLE')

@section('content')

    <div class="detail-card">

        <h1>Ürün Detayı</h1>

        <div class="detail-info">
            <h2>{{ $product->name }}</h2>

            <p class="detail-price">
                {{ $product->price }} TL
            </p>

            <div class="detail-description">
                <h3>Ürün Açıklaması</h3>
                <p>{{ $product->description }}</p>
            </div>
        </div>

        <a href="{{ route('products.index') }}" class="btn btn-detail">
            Ürün Listesine Dön
        </a>

    </div>

@endsection
