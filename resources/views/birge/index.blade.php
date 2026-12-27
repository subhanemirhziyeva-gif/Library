@extends('layouts.app')
@section('title', 'Birgə oxu')

@section('content')
<section class="block">
    <div class="block-head">
        <h2>Birgə oxu</h2>
        <a href="{{ route('leaders') }}">Ayın liderləri →</a>
    </div>
    <p class="lead" id="live-count">Yüklənir…</p>
    <p class="muted">Hər hansı kitab səhifəsində taymeri başla, adın bu siyahıda görünəcək. Fasilə verəndə və ya vaxt bitəndə siyahıdan çıxırsan. Söhbət yoxdur, hamı öz şamını yandırıb sakit oxuyur.</p>
    <ul class="bg-readers" id="live-list"></ul>
    @guest
        <p class="muted"><a href="{{ route('login') }}">Daxil ol</a>, adlar görünsün və sən də siyahıya düşə bilərsən.</p>
    @endguest
</section>
@endsection
