
@extends('layouts.app')

@section('title', 'Ürün Listesi | KLE')

@section('content')

    <div class="products-container">

        <div class="products-header">
            <div>
                <h1>Ürünler</h1>
                <p>Eklediğiniz ürünleri buradan yönetebilirsiniz.</p>
            </div>

            <a href="{{ route('products.create') }}" class="btn btn-add">
                Ürün Ekle
            </a>
        </div>

        @if (session('success'))
            <p class="success-message">{{ session('success') }}</p>
        @endif

        <div class="products-list">

            @forelse ($products as $product)

                <div class="product-card">

                    <div class="product-info">
                        <h2>{{ $product->name }}</h2>
                        <p>{{ $product->price }} TL</p>
                    </div>

                    <div class="product-actions">

                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-detail">
                            Detayları Gör
                        </a>

                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-edit">
                            Düzenle
                        </a>

                        <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-delete"
                                onclick="return confirm('Bu ürünü silmek istediğinize emin misiniz?')">
                                Sil
                            </button>
                        </form>

                    </div>

                </div>

            @empty

                <div class="empty-products">
                    <p>Henüz ürün eklenmedi.</p>
                </div>

            @endforelse

        </div>

    </div>

@endsection
