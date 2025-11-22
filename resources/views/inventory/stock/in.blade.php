@extends('layouts.app')

@section('pageTitle','Stok — Masuk')
@section('pageSub','Catat penerimaan barang ke gudang')

@section('content')
    <div class="page-actions">
        <a class="btn" href="/inventory/products">Kembali ke Produk</a>
    </div>

    <div class="card">
        <div class="card-title">Catat Stok Masuk</div>
        <p class="muted">Pilih produk dan masukkan jumlah penerimaan.</p>
        <form method="post" action="/inventory/stock/in">
            @csrf
            <div>
                <label>Produk</label>
                <select name="product_id" id="productSelect">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" data-stock="{{ $p->quantity }}" {{ old('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
                <div id="currentStock" class="muted" style="margin-top:8px">Stok saat ini: <strong>{{ optional($products->firstWhere('id', old('product_id') ?? ($products->first()->id ?? null)))->quantity ?? 0 }}</strong></div>
                @error('product_id')<div style="color:red">{{ $message }}</div>@enderror
            </div>
            <div>
                <label>Jumlah</label>
                <input name="quantity" type="number" min="1" required value="{{ old('quantity') }}" placeholder="Masukkan jumlah (mis. 10)" />
                @error('quantity')<div style="color:red">{{ $message }}</div>@enderror
            </div>
            <div>
                <label>Catatan (opsional)</label>
                <input name="note" value="{{ old('note') }}" placeholder="Mis. Penerimaan dari supplier X" />
                @error('note')<div style="color:red">{{ $message }}</div>@enderror
            </div>
            <button class="btn" type="submit">Simpan</button>
        </form>
    </div>
    <script>
        (function(){
            const sel = document.getElementById('productSelect');
            const out = document.getElementById('currentStock');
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
