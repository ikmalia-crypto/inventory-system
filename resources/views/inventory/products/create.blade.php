@extends('layouts.app')

@section('pageTitle','Produk — Tambah')
@section('pageSub','Tambahkan produk baru ke inventaris')

@section('content')
    <div class="page-actions">
        <a class="btn" href="/inventory/products">Kembali ke Produk</a>
    </div>
    <div class="card">
        <form method="post" action="/inventory/products">
            @csrf
            <div class="form-grid">
                <div class="form-row">
                    <label>SKU</label>
                    <input name="sku" value="{{ old('sku') }}" />
                    @error('sku')<div style="color:red">{{ $message }}</div>@enderror
                </div>
                <div class="form-row">
                    <label>Nama</label>
                    <input name="name" required value="{{ old('name') }}" />
                    @error('name')<div style="color:red">{{ $message }}</div>@enderror
                </div>
                <div class="form-row">
                    <label>Deskripsi</label>
                    <textarea name="description">{{ old('description') }}</textarea>
                    @error('description')<div style="color:red">{{ $message }}</div>@enderror
                </div>
                <div class="form-row">
                    <label>Harga</label>
                    <input name="price" type="number" step="0.01" value="{{ old('price') }}" />
                    @error('price')<div style="color:red">{{ $message }}</div>@enderror
                </div>
            </div>
            <div style="margin-top:12px"><button class="btn" type="submit">Simpan</button></div>
        </form>
    </div>
@endsection
