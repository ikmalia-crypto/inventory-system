@extends('layouts.app')

@section('pageTitle', ' ')

@section('content')
<style>
    /* CSS khusus untuk halaman login saja */
    .login-page .page-title {
        display: none !important;
    }
    
    .login-hero {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #0c3b5d 0%, #145a74 100%);
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        overflow: hidden;
    }

    .blob {
        position: absolute;
        border-radius: 50%;
        filter: blur(60px);
        opacity: 0.2;
        animation: float 20s infinite ease-in-out;
    }

    .blob.b1 {
        width: 300px;
        height: 300px;
        background: #1e7a9f;
        top: -100px;
        left: -100px;
    }

    .blob.b2 {
        width: 400px;
        height: 400px;
        background: #0f5470;
        bottom: -150px;
        right: -150px;
        animation-delay: 7s;
    }

    @keyframes float {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -30px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
    }

    .login-container {
        width: 100%;
        max-width: 420px;
        position: relative;
        z-index: 1;
        padding: 20px;
    }

    .login-card {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .login-card h2 {
        font-size: 32px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 8px 0;
        text-align: center;
    }

    .login-card .lead {
        font-size: 14px;
        color: #6b7280;
        margin: 0 0 32px 0;
        text-align: center;
    }

    .login-form .form-row {
        margin-bottom: 20px;
    }

    .login-form .form-row label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }

    .login-form .form-row input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 15px;
        transition: all 0.2s;
        box-sizing: border-box;
    }

    .login-form .form-row input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .flash-error {
        padding: 12px 16px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 10px;
        color: #dc2626;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .login-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .login-remember {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: #6b7280;
        cursor: pointer;
    }

    .login-remember input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #0c3b5d;
    }

    .login-cta {
        flex: 1;
        display: flex;
        justify-content: flex-end;
    }

    .login-cta .btn {
        padding: 12px 32px;
        background: linear-gradient(135deg, #0c3b5d 0%, #145a74 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 14px rgba(12, 59, 93, 0.4);
    }

    .login-cta .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(12, 59, 93, 0.6);
    }

    .login-alt {
        text-align: center;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }

    .login-ghost {
        font-size: 14px;
        color: #0c3b5d;
        text-decoration: none;
        font-weight: 500;
    }

    .login-ghost:hover {
        color: #145a74;
    }

    @media (max-width: 640px) {
        .login-card {
            padding: 32px 24px;
        }

        .login-card h2 {
            font-size: 26px;
        }

        .login-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .login-cta {
            justify-content: stretch;
        }

        .login-cta .btn {
            width: 100%;
        }
    }
</style>

<div class="login-hero">
    <div class="blob b1"></div>
    <div class="blob b2"></div>

    <div class="login-container">
        <div class="login-card card">
            <h2>Login</h2>
            <p class="lead">Masuk untuk mengelola inventori Anda dengan cepat dan aman.</p>

            <form class="login-form" method="post" action="/login">
                @csrf
                <div class="form-row">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" required />
                </div>
                <div class="form-row">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Masukkan password" required />
                </div>
                @if($errors->any())
                    <div class="flash-error">{{ $errors->first() }}</div>
                @endif

                <div class="login-actions">
                    <label class="login-remember">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> 
                        Ingat saya
                    </label>
                    <div class="login-cta">
                        <button class="btn" type="submit">Masuk</button>
                    </div>
                </div>

                <div class="login-alt">
                    <a class="login-ghost" href="#">Lupa password?</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Sembunyikan sidebar dan header untuk halaman login
    document.addEventListener('DOMContentLoaded', function() {
        document.body.classList.add('login-page');
        const sidebar = document.querySelector('.sidebar');
        const siteTitle = document.querySelector('.site-title');
        if (sidebar) sidebar.style.display = 'none';
        if (siteTitle) siteTitle.style.display = 'none';
    });
</script>
@endsection