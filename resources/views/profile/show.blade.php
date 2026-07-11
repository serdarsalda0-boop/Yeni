@extends('layout')

@section('title', $user->username . ' - Profil')

@section('content')
<!-- Profil Başlığı -->
<div class="card" style="margin-bottom: 2rem;">
    <div style="display: flex; align-items: center; gap: 2rem; flex-wrap: wrap;">
        <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; flex-shrink: 0;">
            {{ strtoupper(substr($user->username, 0, 1)) }}
        </div>
        <div style="flex-grow: 1;">
            <h1 style="margin-bottom: 0.5rem;">{{ $user->username }}</h1>
            <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                <span class="badge badge-{{ strtolower($user->badge) }}">{{ $user->badge }}</span>
                <span class="text-muted">📧 {{ $user->email }}</span>
                <span class="text-muted">📅 Katılım: {{ $user->created_at->format('d.m.Y') }}</span>
            </div>
            @if ($user->bio)
                <p style="margin-top: 1rem; color: #7f8c8d;">{{ $user->bio }}</p>
            @endif
        </div>
    </div>
</div>

<!-- İstatistikler -->
<div class="stats" style="margin-bottom: 2rem;">
    <div class="stat">
        <div class="stat-number">{{ $stats['questions'] }}</div>
        <div class="stat-label">Soru</div>
    </div>
    <div class="stat">
        <div class="stat-number">{{ $stats['answers'] }}</div>
        <div class="stat-label">Cevap</div>
    </div>
    <div class="stat">
        <div class="stat-number">{{ $stats['comments'] }}</div>
        <div class="stat-label">Yorum</div>
    </div>
    <div class="stat">
        <div class="stat-number">{{ $user->points }}</div>
        <div class="stat-label">Puan</div>
    </div>
</div>

<!-- Soruları -->
<div class="card">
    <h2 style="margin-bottom: 1.5rem;">Son Sorular ({{ $stats['questions'] }})</h2>

    @if ($user->questions->count() > 0)
        @foreach ($user->questions as $question)
            <div style="margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #eee;">
                <h3 style="margin-bottom: 0.5rem;">
                    <a href="{{ route('questions.show', $question->id) }}" style="color: #3498db; text-decoration: none;">
                        {{ $question->title }}
                    </a>
                </h3>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; color: #7f8c8d; font-size: 0.9rem;">
                    <span>{{ $question->category->name ?? 'Kategori Yok' }}</span>
                    <span>📅 {{ $question->created_at->diffForHumans() }}</span>
                    <span>💬 {{ $question->answers->count() }} cevap</span>
                    <span>👁️ {{ $question->views }} görüş</span>
                    @if ($question->is_solved)
                        <span style="color: #27ae60;">✅ Çözüldü</span>
                    @endif
                </div>
            </div>
        @endforeach
    @else
        <p class="text-muted">Bu kullanıcı henüz soru sormamış.</p>
    @endif
</div>

@endsection
