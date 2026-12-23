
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
                    required
                >

                @error('name')
                    <p class="message-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="price">Fiyat:</label>
                <input
                    type="number"
                    name="price"
                    id="price"
                    step="0.01"
                    value="{{ old('price', $product->price) }}"
                    required
                >

                @error('price')
                    <p class="message-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Açıklama:</label>
                <textarea
                    name="description"
                    id="description"
                    required
                >{{ old('description', $product->description) }}</textarea>

                @error('description')
                    <p class="message-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Güncelle</button>

        </form>

        <p>
            <a href="{{ route('products.index') }}">Ürün Listesine Geri Dön</a>
        </p>

    </div>

@endsection
