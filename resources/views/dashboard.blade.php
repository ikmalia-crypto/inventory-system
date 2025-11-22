@extends('layouts.app')

@section('pageTitle','Dashboard')
@section('pageSub','Ringkasan singkat aktivitas dan stok')

@section('content')
    <div class="stats-grid">
        <div class="card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="7" width="18" height="11" rx="2" stroke="#0f172a" stroke-width="1.2" fill="#eef2ff"/><path d="M7 7V5a2 2 0 012-2h6a2 2 0 012 2v2" stroke="#0f172a" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="muted">Total Produk</div>
            <div style="font-size:22px;font-weight:800">{{ $productCount ?? 0 }}</div>
        </div>
        <div class="card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 12h18" stroke="#0f172a" stroke-width="1.2" stroke-linecap="round"/><path d="M6 7h.01M6 17h.01M12 7h.01M12 17h.01M18 7h.01M18 17h.01" stroke="#0f172a" stroke-width="1.2" stroke-linecap="round"/></svg>
            </div>
            <div class="muted">Total Qty (semua produk)</div>
            <div style="font-size:22px;font-weight:800">{{ $totalQuantity ?? 0 }}</div>
        </div>
        <div class="card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="9" stroke="#0f172a" stroke-width="1.2" fill="#fff1f2"/><path d="M12 8v5l3 2" stroke="#0f172a" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="muted">Aksi Terbaru</div>
            <div style="font-size:22px;font-weight:800">{{ $recent->count() ?? 0 }}</div>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-top:0">Mutasi Terakhir</h3>
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Produk</th><th>Tipe</th><th>Qty</th><th>User</th></tr>
            </thead>
            <tbody>
            @foreach($recent as $m)
                <tr>
                    <td>{{ $m->created_at->format('Y-m-d H:i') }}</td>
                    <td>{{ $m->product?->name }}</td>
                    <td><span class="badge {{ $m->type == 'in' ? 'type-in' : 'type-out' }}">{{ strtoupper($m->type) }}</span></td>
                    <td>{{ $m->quantity }}</td>
                    <td>{{ $m->user?->name }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
