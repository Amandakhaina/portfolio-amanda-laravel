<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
</head>
<body>

    <h1>Edit Produk</h1>

    <form action="{{ route('admin.products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Nama Produk</label><br>
        <input type="text" id="name" name="name"
               value="{{ old('name', $product->name) }}">
        @error('name')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br>

        <label for="description">Deskripsi</label><br>
        <textarea id="description" name="description">{{ old('description', $product->description) }}</textarea>
        @error('description')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br>

        <label for="price">Harga</label><br>
        <input type="number" id="price" name="price"
               value="{{ old('price', $product->price) }}">
        @error('price')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br>

        <label for="stock">Stok</label><br>
        <input type="number" id="stock" name="stock"
               value="{{ old('stock', $product->stock) }}">
        @error('stock')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br>

        <label for="category_id">Kategori</label><br>
        <select id="category_id" name="category_id">
            <option value="">-- Tanpa kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Perbarui Produk</button>
    </form>

    <br>
    <a href="{{ route('admin.products.index') }}">Kembali</a>

</body>
</html>
