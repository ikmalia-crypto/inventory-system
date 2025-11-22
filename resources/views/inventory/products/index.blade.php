@extends('layouts.app')

@section('pageTitle','Produk')
@section('pageSub','Kelola daftar produk, stok, dan harga')

@section('content')
    <div class="page-actions">
        <a class="btn" href="/inventory/products/create">Tambah Produk</a>
    </div>

    <div class="card">
        <div class="table-responsive">
        <table class="table-compact">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nama</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($products as $p)
                <tr>
                    <td>{{ $p->sku }}</td>
                    <td><a href="/inventory/products/{{ $p->id }}">{{ $p->name }}</a></td>
                    <td>
                        @if($p->quantity <= 0)
                            <span class="badge low">Habis</span>
                        @elseif($p->quantity <= 5)
                            <span class="badge medium">{{ $p->quantity }}</span>
                        @else
                            <span class="badge ok">{{ $p->quantity }}</span>
                        @endif
                    </td>
                    <td>{{ $p->price }}</td>
                    <td class="actions-cell">
                        <a class="btn small secondary" href="/inventory/products/{{ $p->id }}/edit">Edit</a>
                        <form action="/inventory/products/{{ $p->id }}/delete" method="post" style="display:inline">
                            @csrf
                            <button class="btn small" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    </div>
@endsection
