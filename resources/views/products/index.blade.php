
@extends('layouts.app')

@section('title', 'Ürün Listesi | KLE')

@section('content')

    <h1>Ürün Listesi</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @forelse ($products as $product)

        <p class="product-name">{{ $product->name }} - {{ $product->price }} TL</p>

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

    @empty
        <p>Henüz ürün eklenmedi.</p>
    @endforelse

@endsection
