<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
</head>
<body>

    <h1>Tambah Produk</h1>

    <form action="{{ route('admin.products.store') }}" method="POST">
        @csrf

        <label for="name">Nama Produk</label><br>
        <input type="text" id="name" name="name" value="{{ old('name') }}">
        @error('name')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br>

        <label for="description">Deskripsi</label><br>
        <textarea id="description" name="description">{{ old('description') }}</textarea>
        @error('description')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br>

        <label for="price">Harga</label><br>
        <input type="number" id="price" name="price" value="{{ old('price') }}">
        @error('price')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br>

        <label for="stock">Stok</label><br>
        <input type="number" id="stock" name="stock" value="{{ old('stock') }}">
        @error('stock')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br>

        <label for="category_id">Kategori</label><br>
        <select id="category_id" name="category_id">
            <option value="">-- Tanpa kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Simpan Produk</button>
    </form>

    <br>
    <a href="{{ route('admin.products.index') }}">Kembali</a>

</body>
</html>
