@extends('layouts.app')

@section('pageTitle', $product->name)

@section('content')
    <div class="page-actions">
        <a class="btn" href="/inventory/products">Kembali ke Produk</a>
        <a class="btn" href="/inventory/products/{{ $product->id }}/edit">Edit</a>
    </div>

    <div class="card">
        <div style="display:flex;gap:20px;align-items:flex-start;flex-wrap:wrap">
            <div style="flex:0 0 320px;">
                <div style="background:#fbfdff;padding:12px;border-radius:8px;">
                    <div style="font-weight:700;margin-bottom:8px">Detail Produk</div>
                    <div><strong>SKU:</strong> {{ $product->sku ?? '-' }}</div>
                    <div><strong>Nama:</strong> {{ $product->name }}</div>
                    <div><strong>Qty:</strong> {{ $product->quantity }}</div>
                    <div><strong>Harga:</strong> {{ $product->price }}</div>
                    @if($product->description)
                        <div style="margin-top:8px"><strong>Deskripsi</strong><div class="muted">{{ $product->description }}</div></div>
                    @endif
                </div>

                <div style="margin-top:12px;background:#fff;padding:12px;border-radius:8px;">
                    <svg id="barcode"></svg>
                </div>
            </div>

            <div style="flex:1;min-width:320px;">
                <div class="card-title">Mutasi Stok Terakhir</div>
                <div class="table-responsive">
                    <table class="table-compact">
                        <thead>
                            <tr><th>Tanggal</th><th>Tipe</th><th>Qty</th><th>User</th><th>Catatan</th></tr>
                        </thead>
                        <tbody>
                        @foreach($movements as $m)
                            <tr>
                                <td>{{ $m->created_at }}</td>
                                <td><span class="badge {{ $m->type=='in' ? 'type-in' : 'type-out' }}">{{ $m->type }}</span></td>
                                <td>{{ $m->quantity }}</td>
                                <td>{{ $m->user?->name }}</td>
                                <td>{{ $m->note }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function(){
            var value = '{{ $product->sku ?? $product->id }}';
            var svg = document.getElementById('barcode');
            try{
                JsBarcode(svg, value, {format: "CODE128", displayValue: true, fontSize:14, height:50});
            }catch(e){
                // fallback: show plain text
                svg.parentNode.innerHTML = '<div style="font-weight:700">'+value+'</div>';
            }
        });
    </script>
@endsection
