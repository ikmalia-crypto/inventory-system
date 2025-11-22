@extends('layouts.app')

@section('pageTitle','Stok')

@section('content')
    <div style="display:flex;justify-content:center;gap:12px;margin-bottom:18px">
        <a class="btn" href="/inventory/stock/in">Stok Masuk</a>
        <a class="btn" href="/inventory/stock/out">Stok Keluar</a>
    </div>

    <div class="card">
        <p class="muted">Pilih aksi stok: catat penerimaan (masuk) atau pengeluaran (keluar).</p>
    </div>
@endsection
