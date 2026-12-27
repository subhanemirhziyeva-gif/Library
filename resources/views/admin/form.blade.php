@extends('layouts.app')
@php use Illuminate\Support\Str; @endphp
@section('title', $book->exists ? 'Kitabı düzəlt' : 'Yeni kitab')

@section('content')
<section class="block">
    <div class="block-head"><h2>{{ $book->exists ? 'Kitabı düzəlt' : 'Yeni kitab əlavə et' }}</h2></div>

    <form class="admin-form" method="post" enctype="multipart/form-data"
          action="{{ $book->exists ? route('admin.update', $book) : route('admin.store') }}">
        @csrf
        @if($book->exists) @method('PUT') @endif

        <label>Kitabın adı <input name="title" value="{{ old('title', $book->title) }}" required></label>
        <label>Müəllif <input name="author" value="{{ old('author', $book->author) }}" required></label>
        <label>Janr <input name="genre" value="{{ old('genre', $book->genre) }}" list="genre-list" required></label>
        <datalist id="genre-list">
            @foreach(\App\Models\Book::select('genre')->distinct()->pluck('genre') as $g)<option value="{{ $g }}">@endforeach
        </datalist>
        <div class="two">
            <label>İl <input type="number" name="year" value="{{ old('year', $book->year) }}"></label>
            <label>Səhifə sayı <input type="number" name="pages" value="{{ old('pages', $book->pages) }}"></label>
        </div>
        <label>Qısa təsvir <textarea name="description" rows="4">{{ old('description', $book->description) }}</textarea></label>
        <div class="two">
            <label>Üz qabığı rəngi <input type="color" name="cover_color" value="{{ old('cover_color', $book->cover_color) }}"></label>
            <label>Yazı rəngi <input type="color" name="text_color" value="{{ old('text_color', $book->text_color) }}"></label>
        </div>
        <label>Üz qabığı şəkli (istəyə bağlı)
            <input type="file" name="cover_image" accept="image/*">
        </label>
        <label>və ya şəkil linki
            <input type="text" name="cover_link" value="{{ old('cover_link', Str::startsWith($book->cover_image ?? '', ['http', '/']) ? $book->cover_image : '') }}" placeholder="https://... və ya /images/covers/kitab.png">
        </label>
        <label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $book->is_featured))> Ana səhifədə populyar kimi göstər</label>

        @if($errors->any())
            <ul class="err-list">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        @endif

        <div class="auth-actions">
            <button class="btn btn-primary" type="submit">{{ $book->exists ? 'Dəyişiklikləri saxla' : 'Kitabı əlavə et' }}</button>
            <a href="{{ route('admin.index') }}">Ləğv et</a>
        </div>
    </form>
</section>
@endsection
