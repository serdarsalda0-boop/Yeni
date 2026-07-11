@extends('layout')
@section('title', 'Giriş Yap')
@section('content')
<div class="card" style="max-width: 400px; margin: 3rem auto;">
    <h1 style="text-align: center; margin-bottom: 2rem;">Giriş Yap</h1>
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="email">E-Posta *</label>
            <input type="email" id="email" name="email" placeholder="E-posta adresiniz" value="{{ old('email') }}" required>
            @error('email')
                <span class="text-danger" style="display: block; margin-top: 0.25rem;">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="password">Şifre *</label>
            <input type="password" id="password" name="password" placeholder="Şifreniz" required>
            @error('password')
                <span class="text-danger" style="display: block; margin-top: 0.25rem;">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" style="width: 100%; margin-bottom: 1rem;">Giriş Yap</button>
        <p style="text-align: center; color: #7f8c8d;">Hesabınız yok mu? <a href="{{ route('register') }}" style="color: #3498db; text-decoration: none;">Kayıt Olun</a></p>
    </form>
</div>
@endsection