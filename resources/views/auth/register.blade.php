@extends('layout')
@section('title', 'Kayıt Ol')
@section('content')
<div class="card" style="max-width: 400px; margin: 3rem auto;">
    <h1 style="text-align: center; margin-bottom: 2rem;">Kayıt Ol</h1>
    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="username">Kullanıcı Adı *</label>
            <input type="text" id="username" name="username" placeholder="Kullanıcı adınız" value="{{ old('username') }}" required>
            @error('username')
                <span class="text-danger" style="display: block; margin-top: 0.25rem;">{{ $message }}</span>
            @enderror
        </div>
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
        <div class="form-group">
            <label for="password_confirmation">Şifre Tekrar *</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Şifrenizi tekrar giriniz" required>
        </div>
        <button type="submit" style="width: 100%; margin-bottom: 1rem;">Kayıt Ol</button>
        <p style="text-align: center; color: #7f8c8d;">Zaten hesabım var? <a href="{{ route('login') }}" style="color: #3498db; text-decoration: none;">Giriş Yap</a></p>
    </form>
</div>
@endsection