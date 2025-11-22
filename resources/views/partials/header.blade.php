<div style="padding:10px;background:#f5f5f5;border-bottom:1px solid #ddd;margin-bottom:12px;">
    <div style="display:flex;justify-content:space-between;align-items:center">
        <div>
            <a href="/">Home</a> |
            <a href="/inventory/products">Produk</a> |
            <a href="/inventory/stock/in">Stok Masuk</a> |
            <a href="/inventory/stock/out">Stok Keluar</a> |
            <a href="/inventory/reports">Laporan</a>
        </div>
        <div>
            @auth
                Halo, {{ auth()->user()->name }}
                <form method="post" action="/logout" style="display:inline">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="/login">Login</a>
            @endauth
        </div>
    </div>
</div>
@include('partials.flash')
