@extends('layouts.app')
@section('title', 'Ayın liderləri')

@section('content')
<section class="block">
    <div class="block-head">
        <h2>{{ now()->locale('az')->translatedFormat('F Y') }} liderləri</h2>
        <a href="{{ route('together') }}">← Birgə oxu</a>
    </div>
    @if($rows->isEmpty())
        <p class="muted">Bu ay hələ heç kim kitab bitirməyib. Kitabın səhifəsində “Oxudum” düyməsinə bas.</p>
    @else
        <ol class="bg-leaders">
            @foreach($rows as $i => $row)
                <li>
                    <span class="bg-rank">{{ $i + 1 }}</span>
                    <span class="bg-name">{{ \Illuminate\Support\Str::before($users[$row->user_id]->name ?? 'İstifadəçi', ' ') }}</span>
                    <span class="bg-total">{{ $row->total }} kitab</span>
                </li>
            @endforeach
        </ol>
    @endif
</section>
@endsection
