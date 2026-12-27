@extends('layouts.app')
@section('title', 'Kitab klubları')

@section('content')
<section class="block">
    <div class="block-head">
        <h2>Kitab klubları</h2>
        @auth
            <a href="{{ route('clubs.create') }}" class="btn btn-primary">Klub yarat</a>
        @else
            <a href="{{ route('login') }}">Klub yaratmaq üçün daxil ol</a>
        @endauth
    </div>
    @if($clubs->isEmpty())
        <p class="muted">Hələ klub yoxdur. İlk klubu sən yarada bilərsən.</p>
    @else
        <div class="bg-clubs">
            @foreach($clubs as $club)
                <a class="bg-club" href="{{ route('clubs.show', $club) }}">
                    <strong>{{ $club->name }}</strong>
                    <span class="muted">{{ $club->book->title ?? 'Kitab seçilməyib' }}</span>
                    <span class="muted">{{ $club->members_count }} üzv</span>
                </a>
            @endforeach
        </div>
    @endif
</section>
@endsection
