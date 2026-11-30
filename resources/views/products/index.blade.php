<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürün Listesi</title>
</head>
<body>


    <h1>Ürün Listesi</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @forelse ($products as $product)
       <p> {{ $product->name }} - {{ $product->price }} TL</p>
       <a href="{{ route('products.show', $product->id) }}">Detayları Gör</a>

       <a href="{{ route('products.edit', $product->id) }}">Düzenle</a>

         <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Bu ürünü silmek istediğinize emin misiniz?')">Sil</button>
          </form>
    @empty
        <p>Henüz ürün eklenmedi.</p>
    @endforelse
    

</body>
</html>