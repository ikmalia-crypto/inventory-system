@extends('layouts.app')

@section('pageTitle','Laporan')
@section('pageSub','Melihat mutasi stok dan ringkasan produk')

@section('content')
    <div style="display:flex;justify-content:flex-end;align-items:center;margin-bottom:12px">
        <a class="btn" href="/inventory/products">Kembali ke Produk</a>
    </div>

    <div class="card">
        <div class="card-title">Ringkasan Produk</div>
        <table>
            <thead>
                <tr><th>Nama</th><th>Qty</th><th>Harga</th></tr>
            </thead>
            <tbody>
            @foreach($products as $p)
                <tr>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->quantity }}</td>
                    <td>{{ $p->price }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="card-title">Mutasi Terakhir</div>
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Produk</th><th>Tipe</th><th>Qty</th><th>User</th><th>Catatan</th></tr>
            </thead>
            <tbody>
            @foreach($movements as $m)
                <tr>
                    <td>{{ $m->created_at }}</td>
                    <td>{{ $m->product?->name }}</td>
                    <td>{{ $m->type }}</td>
                    <td>{{ $m->quantity }}</td>
                    <td>{{ $m->user?->name }}</td>
                    <td>{{ $m->note }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
