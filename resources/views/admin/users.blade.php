@extends('layout')

@section('title', 'Kullanıcılar - Admin')

@section('content')
<div class="card-header" style="margin-bottom: 2rem;">
    <h1>👥 Kullanıcılar Yönetimi</h1>
</div>

<div class="card" style="margin-bottom: 2rem;">
    <form method="GET" action="{{ route('admin.users') }}" style="display: flex; gap: 1rem;">
        <input type="text" name="search" placeholder="Kullanıcı ara..." value="{{ request('search') }}" style="flex: 1;">
        <button type="submit">Ara</button>
    </form>
</div>

<div style="overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa; border-bottom: 2px solid #ddd;">
                <th style="padding: 1rem; text-align: left; font-weight: 600;">Kullanıcı</th>
                <th style="padding: 1rem; text-align: left; font-weight: 600;">E-Posta</th>
                <th style="padding: 1rem; text-align: left; font-weight: 600;">Ünvan</th>
                <th style="padding: 1rem; text-align: left; font-weight: 600;">Puan</th>
                <th style="padding: 1rem; text-align: left; font-weight: 600;">Tarih</th>
                <th style="padding: 1rem; text-align: left; font-weight: 600;">İşlem</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 1rem;"><strong>{{ $user->username }}</strong></td>
                    <td style="padding: 1rem;">{{ $user->email }}</td>
                    <td style="padding: 1rem;">
                        <span class="badge badge-{{ strtolower($user->badge) }}">{{ $user->badge }}</span>
                    </td>
                    <td style="padding: 1rem;">{{ $user->points }}</td>
                    <td style="padding: 1rem; color: #7f8c8d;">{{ $user->created_at->format('d.m.Y') }}</td>
                    <td style="padding: 1rem;">
                        <form method="POST" action="{{ route('admin.users.delete', $user->id) }}" style="display: inline;" onsubmit="return confirm('Emin misiniz?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="padding: 0.5rem 1rem; background: #e74c3c; color: white; border: none; border-radius: 4px; cursor: pointer;">Sil</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 2rem; text-align: center; color: #7f8c8d;">Kullanıcı bulunamadı</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 2rem;">{{ $users->links() }}</div>

@endsection
