
@extends('layouts.app')
@section('title','Ürün Ekle | KLE')

@section('content')

    <h1>Yeni Ürün Ekle</h1>

    <form action="{{ route('products.store') }}" method="POST">

        @csrf

        <label for="name" class="product-name">Ürün Adı:</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}">
        <br>

        <label for="price" class="product-name">Fiyat:</label>
        <input type="number" id="price" name="price" value="{{ old('price') }}" step="0.01">
        <br>

        <label for="description" class="product-name">Açıklama:</label>
        <br>
        <textarea id="description" name="description">{{ old('description') }}</textarea>
        <br>

        <button type="submit">Ürün Ekle</button>

    </form>

@endsection
