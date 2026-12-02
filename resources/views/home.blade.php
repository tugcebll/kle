<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KLE - Ana Sayfa</title>
</head>
<body>

   
    @extends('layouts.app')

    
    @section('title', 'Ana Sayfa | KLE')
  
    @section('content')
        <h1>KLE Ürün Yönetim Sistemi</h1>

        <p>Hoş geldiniz! Ürünlerinizi buradan yönetebilirsiniz.</p>

        <a href="{{ route('products.index') }}">Ürünleri Gör</a>
    @endsection

</body>
</html>