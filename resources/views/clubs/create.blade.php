@extends('layouts.app')
@section('title', 'Yeni klub')

@section('content')
<section class="block">
    <div class="block-head"><h2>Yeni kitab klubu</h2></div>
    <form method="post" action="{{ route('clubs.store') }}" class="admin-form">@csrf
        <label>Klubun adı
            <input type="text" name="name" value="{{ old('name') }}" maxlength="60" required>
        </label>
        @error('name')<p class="err">{{ $message }}</p>@enderror

        <label>Qısa təsvir
            <textarea name="description" rows="3" maxlength="300">{{ old('description') }}</textarea>
        </label>
        @error('description')<p class="err">{{ $message }}</p>@enderror

        <label>Bu ayın kitabı
            <select name="book_id">
                <option value="">Sonra seçərik</option>
                @foreach($books as $book)
                    <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>{{ $book->title }}</option>
                @endforeach
            </select>
        </label>
        @error('book_id')<p class="err">{{ $message }}</p>@enderror

        <button class="btn btn-primary" type="submit">Klubu yarat</button>
    </form>
</section>
@endsection
