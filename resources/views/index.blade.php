@extends('layout')
@section('title', 'Ana Sayfa')
@section('content')
<div style="text-align: center; padding: 3rem 0;">
    <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">Soru-Cevap Platformuna Hoşgeldiniz</h1>
    <p style="font-size: 1.2rem; color: #7f8c8d; margin-bottom: 2rem;">Sorularınızı sorun, cevaplar alın, bilgi paylaşın ve toplulukta yer alın.</p>
    <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin: 3rem 0;">
        <div class="stat">
            <div class="stat-number" id="questionCount">0</div>
            <div class="stat-label">Soru</div>
        </div>
        <div class="stat">
            <div class="stat-number" id="answerCount">0</div>
            <div class="stat-label">Cevap</div>
        </div>
        <div class="stat">
            <div class="stat-number" id="userCount">0</div>
            <div class="stat-label">Kullanıcı</div>
        </div>
    </div>
    <div style="margin-top: 2rem;">
        @auth
            <a href="{{ route('questions.index') }}" style="display: inline-block; padding: 1rem 2rem; background: #3498db; color: white; text-decoration: none; border-radius: 4px; font-weight: 500;">Soruları Göster</a>
        @else
            <a href="{{ route('login') }}" style="display: inline-block; padding: 1rem 2rem; background: #3498db; color: white; text-decoration: none; border-radius: 4px; font-weight: 500; margin-right: 1rem;">Giriş Yap</a>
            <a href="{{ route('register') }}" style="display: inline-block; padding: 1rem 2rem; background: #27ae60; color: white; text-decoration: none; border-radius: 4px; font-weight: 500;">Kayıt Ol</a>
        @endauth
    </div>
</div>
<div class="grid" style="margin-top: 4rem;">
    <div class="card"><h3>❓ Soru Sorun</h3><p style="color: #7f8c8d; margin: 1rem 0;">Aklınızda sorulan sorular sorun ve topluluk tarafından cevaplar alın.</p></div>
    <div class="card"><h3>💬 Cevaplar Verin</h3><p style="color: #7f8c8d; margin: 1rem 0;">Bilginizi paylaşın ve diğer kullanıcılara yardımcı olun.</p></div>
    <div class="card"><h3>🏆 Puan Kazanın</h3><p style="color: #7f8c8d; margin: 1rem 0;">Soru sorup, cevap vererek puan kazanın ve ünvanlar açılır.</p></div>
</div>
@section('extra-js')
<script>
    document.getElementById('questionCount').textContent = Math.floor(Math.random() * 1000);
    document.getElementById('answerCount').textContent = Math.floor(Math.random() * 2000);
    document.getElementById('userCount').textContent = Math.floor(Math.random() * 500);
</script>
@endsection
@endsection