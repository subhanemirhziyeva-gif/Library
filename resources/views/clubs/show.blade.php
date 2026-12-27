@extends('layouts.app')
@section('title', $club->name)

@section('content')
<section class="block">
    <div class="block-head">
        <h2>{{ $club->name }}</h2>
        <a href="{{ route('clubs.index') }}">← Bütün klublar</a>
    </div>
    @if($club->description)<p>{{ $club->description }}</p>@endif
    <p class="muted">
        Kitab:
        @if($club->book)
            <a href="{{ route('books.show', $club->book) }}">{{ $club->book->title }}</a>
        @else
            hələ seçilməyib
        @endif
        · Sahibi: {{ \Illuminate\Support\Str::before($club->owner->name ?? 'İstifadəçi', ' ') }}
    </p>

    <div class="bg-actions">
        @auth
            @if($isMember)
                <form method="post" action="{{ route('clubs.leave', $club) }}">@csrf
                    <button class="btn btn-ghost" type="submit">Klubdan çıx</button>
                </form>
            @else
                <form method="post" action="{{ route('clubs.join', $club) }}">@csrf
                    <button class="btn btn-primary" type="submit">Klubə qoşul</button>
                </form>
            @endif
            @if($club->owner_id === auth()->id() || auth()->user()->is_admin)
                <form method="post" action="{{ route('clubs.destroy', $club) }}" onsubmit="return confirm('Klubu silmək istəyirsən?')">@csrf @method('DELETE')
                    <button class="btn btn-danger" type="submit">Klubu sil</button>
                </form>
            @endif
        @else
            <a class="btn btn-primary" href="{{ route('login') }}">Qoşulmaq üçün daxil ol</a>
        @endauth
    </div>
</section>

<section class="block">
    <div class="block-head"><h2>Üzvlər ({{ $members->count() }})</h2></div>
    <p class="muted">{{ $members->map(fn($m) => \Illuminate\Support\Str::before($m->name, ' '))->implode(', ') }}</p>
</section>

<section class="block">
    <div class="block-head"><h2>Müzakirə</h2></div>
    @forelse($messages as $m)
        <div class="bg-msg">
            <div>
                <strong>{{ \Illuminate\Support\Str::before($m->user->name ?? 'İstifadəçi', ' ') }}</strong>
                <span class="muted">{{ $m->created_at->diffForHumans() }}</span>
            </div>
            <p>{{ $m->body }}</p>
            @auth
                @if($m->user_id === auth()->id() || auth()->user()->is_admin)
                    <form method="post" action="{{ route('clubs.messages.delete', [$club, $m]) }}">@csrf @method('DELETE')
                        <button class="bg-link" type="submit">Sil</button>
                    </form>
                @endif
            @endauth
        </div>
    @empty
        <p class="muted">Hələ mesaj yoxdur.</p>
    @endforelse

    @auth
        @if($isMember)
            <form method="post" action="{{ route('clubs.messages.store', $club) }}" class="admin-form">@csrf
                <label>Mesajın
                    <textarea name="body" rows="3" maxlength="500" required>{{ old('body') }}</textarea>
                </label>
                @error('body')<p class="err">{{ $message }}</p>@enderror
                <button class="btn btn-primary" type="submit">Göndər</button>
            </form>
        @else
            <p class="muted">Mesaj yazmaq üçün klubə qoşul.</p>
        @endif
    @endauth
</section>
@endsection
