@extends('layouts.main')

@section('title', $product->name)

@section('content')
    <h1>{{ $product->name }}</h1>

    <p>{{ $product->description }}</p>

    <p>
        <strong>Kategori:</strong>
        {{ $product->category?->name ?? 'Tanpa kategori' }}
    </p>

    <p>
        <strong>Harga:</strong>
        Rp {{ number_format($product->price, 0, ',', '.') }}
    </p>

    <p>
        <strong>Stok:</strong>
        {{ $product->stock }} unit
    </p>

    <a href="{{ route('products.index') }}">
        &larr; Kembali ke Daftar Produk
    </a>
@endsection
