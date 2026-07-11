@extends('layout')
@section('title', 'Sorular')
@section('content')
<div class="card-header" style="margin-bottom: 2rem;">
    <h1 style="flex-grow: 1;">Tüm Sorular</h1>
    @auth
        <a href="{{ route('questions.create') }}" style="display: inline-block; padding: 0.75rem 1.5rem; background: #27ae60; color: white; text-decoration: none; border-radius: 4px;">+ Soru Sor</a>
    @endauth
</div>
<div class="card" style="margin-bottom: 2rem;">
    <form method="GET" action="{{ route('questions.index') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; align-items: end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label>Kategori</label>
            <select name="category">
                <option value="">Tümü</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label>Sıralama</label>
            <select name="sort">
                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>En Yeni</option>
                <option value="most-viewed" {{ request('sort') == 'most-viewed' ? 'selected' : '' }}>En Çok Görüntülenen</option>
                <option value="most-answered" {{ request('sort') == 'most-answered' ? 'selected' : '' }}>En Çok Cevaplanan</option>
                <option value="unanswered" {{ request('sort') == 'unanswered' ? 'selected' : '' }}>Cevapsız</option>
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label>Ara</label>
            <input type="text" name="search" placeholder="Soruyu ara..." value="{{ request('search') }}">
        </div>
        <button type="submit">Filtrele</button>
    </form>
</div>
@if ($questions->count())
    @foreach ($questions as $question)
        <div class="card" style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: flex-start; gap: 2rem;">
            <div style="flex-grow: 1;">
                <h2 style="margin-bottom: 0.5rem;"><a href="{{ route('questions.show', $question->id) }}" style="color: #3498db; text-decoration: none;">{{ $question->title }}</a></h2>
                <p style="color: #7f8c8d; margin-bottom: 1rem;">{{ Str::limit($question->content, 150) }}</p>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
                    <span class="badge">{{ $question->category->name ?? 'Kategori Yok' }}</span>
                    <span class="text-muted">👤 <a href="{{ route('profile.show', $question->user->username) }}" style="color: #7f8c8d; text-decoration: none;">{{ $question->user->username }}</a></span>
                    <span class="text-muted">📅 {{ $question->created_at->diffForHumans() }}</span>
                    @if ($question->is_solved)
                        <span style="color: #27ae60; font-weight: 500;">✅ Çözüldü</span>
                    @endif
                </div>
            </div>
            <div style="text-align: right; min-width: 100px;">
                <div style="font-size: 2rem; font-weight: bold; color: #3498db;">{{ $question->answers->count() }}</div>
                <div class="text-muted">Cevap</div>
                <div style="margin-top: 0.5rem; font-size: 0.9rem; color: #7f8c8d;">👁️ {{ $question->views }}</div>
            </div>
        </div>
    @endforeach
    <div style="text-align: center; margin-top: 2rem;">{{ $questions->links() }}</div>
@else
    <div class="card" style="text-align: center; padding: 3rem;">
        <h2>Soru bulunamadı</h2>
        <p class="text-muted" style="margin-top: 1rem;">Lütfen filtreleri değiştirerek tekrar deneyin.</p>
    </div>
@endif
@endsection