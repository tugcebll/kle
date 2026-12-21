@extends('layouts.app')

@section('title', 'Ürün Düzenle | KLE')

@section('content')

    <div class="form-card">

        <h1>Ürün Düzenle</h1>

        <form action="{{ route('products.update', $product->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Ürün Adı:</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $product->name) }}"
                >
            </div>

            <div class="form-group">
                <label for="price">Fiyat:</label>
                <input
                    type="number"
                    name="price"
                    id="price"
                    step="0.01"
                    value="{{ old('price', $product->price) }}"
                >
            </div>

            <div class="form-group">
                <label for="description">Açıklama:</label>
                <textarea name="description" id="description">{{ old('description', $product->description) }}</textarea>
            </div>

            <button type="submit" class="btn-primary">Güncelle</button>

        </form>

        <p>
            <a href="{{ route('products.index') }}">Ürün Listesine Geri Dön</a>
        </p>

    </div>

@endsection