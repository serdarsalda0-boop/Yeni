@extends('layout')
@section('title', $question->title)
@section('content')
<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header">
        <div>
            <h1 style="margin-bottom: 1rem;">{{ $question->title }}</h1>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
                <span class="badge">{{ $question->category->name }}</span>
                <span class="text-muted">👤 {{ $question->user->username }}</span>
                <span class="text-muted">📅 {{ $question->created_at->format('d.m.Y H:i') }}</span>
                <span class="text-muted">👁️ {{ $question->views }} görüş</span>
                @if ($question->is_solved)
                    <span style="color: #27ae60; font-weight: 500;">✅ Çözüldü</span>
                @endif
            </div>
        </div>
        @auth
            @if (Auth::id() === $question->user_id)
                <div class="btn-group" style="gap: 0.5rem;">
                    <a href="{{ route('questions.edit', $question->id) }}" class="btn" style="display: inline-block; padding: 0.5rem 1rem; background: #3498db; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9rem;">✏️ Düzenle</a>
                    <form method="POST" action="{{ route('questions.destroy', $question->id) }}" style="display: inline;" onsubmit="return confirm('Emin misiniz?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="padding: 0.5rem 1rem; font-size: 0.9rem;" class="btn-danger">🗑️ Sil</button>
                    </form>
                </div>
            @endif
        @endauth
    </div>
    <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 4px; line-height: 1.8;">{!! nl2br(e($question->content)) !!}</div>
</div>
<div style="margin-bottom: 2rem;">
    <h2 style="margin-bottom: 1.5rem;">💬 Cevaplar ({{ $question->answers->count() }})</h2>
    @if ($question->answers->count() > 0)
        @foreach ($answers as $answer)
            <div class="card" style="margin-bottom: 1.5rem; border-left: 4px solid {{ $answer->is_accepted ? '#27ae60' : '#ddd' }};">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                    <div>
                        <strong style="display: flex; align-items: center; gap: 0.5rem;">{{ $answer->user->username }}<span class="badge badge-{{ strtolower($answer->user->badge) }}">{{ $answer->user->badge }}</span></strong>
                        <small class="text-muted">{{ $answer->created_at->diffForHumans() }}</small>
                        @if ($answer->is_accepted)
                            <div style="color: #27ae60; font-weight: 500; margin-top: 0.5rem;">✅ Kabul Edilen Cevap</div>
                        @endif
                    </div>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <strong style="font-size: 1.5rem; color: #3498db;">{{ $answer->votes }}</strong>
                        @auth
                            <form method="POST" action="{{ route('answers.vote', $answer->id) }}" style="display: inline;">
                                @csrf
                                <input type="hidden" name="vote_type" value="like">
                                <button type="submit" title="Beğen" style="background: none; border: none; cursor: pointer; font-size: 1.5rem; color: #95a5a6;">👍</button>
                            </form>
                            <form method="POST" action="{{ route('answers.vote', $answer->id) }}" style="display: inline;">
                                @csrf
                                <input type="hidden" name="vote_type" value="dislike">
                                <button type="submit" title="Beğenme" style="background: none; border: none; cursor: pointer; font-size: 1.5rem; color: #95a5a6;">👎</button>
                            </form>
                        @endauth
                    </div>
                </div>
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">{!! nl2br(e($answer->content)) !!}</div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div><small class="text-muted">💬 {{ $answer->comments->count() }} Yorum</small></div>
                    <div class="btn-group" style="gap: 0.5rem;">
                        @auth
                            @if (Auth::id() === $question->user_id && !$answer->is_accepted)
                                <form method="POST" action="{{ route('answers.accept', $answer->id) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" style="padding: 0.5rem 1rem; font-size: 0.9rem; background: #27ae60;">✅ Kabul Et</button>
                                </form>
                            @endif
                            @if (Auth::id() === $answer->user_id)
                                <a href="#" class="btn" style="display: inline-block; padding: 0.5rem 1rem; background: #3498db; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9rem;">✏️ Düzenle</a>
                                <form method="POST" action="{{ route('answers.destroy', $answer->id) }}" style="display: inline;" onsubmit="return confirm('Emin misiniz?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="padding: 0.5rem 1rem; font-size: 0.9rem;" class="btn-danger">🗑️ Sil</button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
                @if ($answer->comments->count() > 0)
                    <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #eee;">
                        @foreach ($answer->comments as $comment)
                            <div style="margin-bottom: 1rem; padding-left: 1rem; border-left: 2px solid #ddd;">
                                <strong>{{ $comment->user->username }}</strong>
                                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                <p style="margin-top: 0.5rem;">{{ $comment->content }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
                @auth
                    <form action="{{ route('comments.store', $answer->id) }}" method="POST" style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #eee;">
                        @csrf
                        <div class="form-group" style="margin-bottom: 0.5rem;">
                            <textarea name="content" placeholder="Yorum ekleyin..." rows="2" required style="resize: vertical;"></textarea>
                        </div>
                        <button type="submit" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Yorum Ekle</button>
                    </form>
                @endauth
            </div>
        @endforeach
        {{ $answers->links() }}
    @else
        <div class="card" style="text-align: center; padding: 2rem;">
            <p class="text-muted">Henüz cevap yok. İlk cevabı vermeyi denemek ister misiniz?</p>
        </div>
    @endif
</div>
@auth
    <div class="card">
        <h2 style="margin-bottom: 1.5rem;">Cevap Verin</h2>
        <form action="{{ route('answers.store', $question->id) }}" method="POST">
            @csrf
            <div class="form-group">
                <textarea name="content" placeholder="Cevabınızı yazınız..." rows="6" required></textarea>
                @error('content')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit">Cevabı Yayınla</button>
        </form>
    </div>
@else
    <div class="card" style="text-align: center; background: #f8f9fa;">
        <p class="text-muted" style="margin-bottom: 1rem;">Cevap vermek için lütfen giriş yapınız.</p>
        <a href="{{ route('login') }}" style="display: inline-block; padding: 0.75rem 1.5rem; background: #3498db; color: white; text-decoration: none; border-radius: 4px;">Giriş Yap</a>
    </div>
@endauth
@endsection