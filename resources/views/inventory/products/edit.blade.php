@extends('layouts.app')

@section('pageTitle','Produk — Edit')
@section('pageSub','Ubah detail produk yang dipilih')

@section('content')
    <div class="page-actions">
        <a class="btn" href="/inventory/products">Kembali ke Produk</a>
    </div>
    <div class="card">
        <form method="post" action="/inventory/products/{{ $product->id }}">
            @csrf
            <div class="form-grid">
                <div class="form-row">
                    <label>SKU</label>
                    <input name="sku" value="{{ old('sku', $product->sku) }}" />
                    @error('sku')<div style="color:red">{{ $message }}</div>@enderror
                </div>
                <div class="form-row">
                    <label>Nama</label>
                    <input name="name" value="{{ old('name', $product->name) }}" required />
                    @error('name')<div style="color:red">{{ $message }}</div>@enderror
                </div>
                <div class="form-row">
                    <label>Deskripsi</label>
                    <textarea name="description">{{ old('description', $product->description) }}</textarea>
                    @error('description')<div style="color:red">{{ $message }}</div>@enderror
                </div>
                <div class="form-row">
                    <label>Harga</label>
                    <input name="price" type="number" step="0.01" value="{{ old('price', $product->price) }}" />
                    @error('price')<div style="color:red">{{ $message }}</div>@enderror
                </div>
            </div>
            <div style="margin-top:12px"><button class="btn" type="submit">Simpan</button></div>
        </form>
    </div>
@endsection
