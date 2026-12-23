
@extends('layouts.app')

@section('title', 'Ürün Ekle | KLE')

@section('content')

    <div class="form-card">

        <h1>Yeni Ürün Ekle</h1>

        <form action="{{ route('products.store') }}" method="POST">

            @csrf

            <div class="form-group">
                <label for="name">Ürün Adı:</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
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
                    id="price"
                    name="price"
                    value="{{ old('price') }}"
                    step="0.01"
                    min="0"
                    required
                >

                @error('price')
                    <p class="message-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Açıklama:</label>
                <textarea
                    id="description"
                    name="description"
                    required
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="message-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Ürün Ekle</button>

        </form>

    </div>

@endsection
