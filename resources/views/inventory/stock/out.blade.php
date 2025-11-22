@extends('layouts.app')

@section('pageTitle','Stok — Keluar')
@section('pageSub','Catat pengeluaran barang dari gudang')

@section('content')
    <div class="page-actions">
        <a class="btn" href="/inventory/products">Kembali ke Produk</a>
    </div>

    <div class="card">
        <div class="card-title">Catat Stok Keluar</div>
        <p class="muted">Pilih produk dan masukkan jumlah pengeluaran.</p>
        <form method="post" action="/inventory/stock/out">
            @csrf
            <div>
                <label>Produk</label>
                <select name="product_id" id="productSelectOut">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" data-stock="{{ $p->quantity }}" {{ old('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
                <div id="currentStockOut" class="muted" style="margin-top:8px">Stok saat ini: <strong>{{ optional($products->firstWhere('id', old('product_id') ?? ($products->first()->id ?? null)))->quantity ?? 0 }}</strong></div>
                @error('product_id')<div style="color:red">{{ $message }}</div>@enderror
            </div>
            <div>
                <label>Jumlah</label>
                <input name="quantity" type="number" min="1" required value="{{ old('quantity') }}" placeholder="Masukkan jumlah (mis. 5)" />
                @error('quantity')<div style="color:red">{{ $message }}</div>@enderror
            </div>
            <div>
                <label>Catatan (opsional)</label>
                <input name="note" value="{{ old('note') }}" placeholder="Mis. Pengeluaran untuk penjualan" />
                @error('note')<div style="color:red">{{ $message }}</div>@enderror
            </div>
            <button class="btn" type="submit">Simpan</button>
        </form>
    </div>
    <script>
        (function(){
            const sel = document.getElementById('productSelectOut');
            const out = document.getElementById('currentStockOut');
            if (!sel || !out) return;
            function update(){
                const opt = sel.options[sel.selectedIndex];
                const stock = opt?.dataset?.stock ?? '0';
                out.querySelector('strong').textContent = stock;
            }
            sel.addEventListener('change', update);
            document.addEventListener('DOMContentLoaded', update);
        })();
    </script>
@endsection
