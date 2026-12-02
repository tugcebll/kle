
@extends('layouts.app')

@section('title', 'Ana Sayfa | KLE')

@section('content')
    <h1>KLE Ürün Yönetim Sistemi</h1>

    <p>Hoş geldiniz! Ürünlerinizi buradan yönetebilirsiniz.</p>

    <a href="{{ route('products.index') }}">Ürünleri Gör</a>
@endsection
