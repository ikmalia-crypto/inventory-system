@if(session('success'))
    <div style="padding:8px;background:#e6ffed;border:1px solid #b7f0c5;color:#0a7a2a;margin-bottom:10px;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="padding:8px;background:#ffe6e6;border:1px solid #f0b7b7;color:#7a0a0a;margin-bottom:10px;">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div style="padding:8px;background:#fff7e6;border:1px solid #f1e0b7;color:#7a560a;margin-bottom:10px;">
        <strong>Terjadi beberapa kesalahan:</strong>
        <ul>
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif
