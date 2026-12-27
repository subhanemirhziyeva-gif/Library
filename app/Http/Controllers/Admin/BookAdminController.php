<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookAdminController extends Controller
{
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'author' => ['required', 'string', 'max:120'],
            'genre' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:2000'],
            'year' => ['nullable', 'integer', 'between:1,2100'],
            'pages' => ['nullable', 'integer', 'between:1,5000'],
            'cover_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'text_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'cover_image' => ['nullable', 'image', 'max:3072'],
            'cover_link' => ['nullable', 'string', 'max:500'],
        ];
    }

    private function deleteLocalCover(Book $book): void
    {
        $c = $book->cover_image;
        if ($c && ! str_starts_with($c, 'http') && ! str_starts_with($c, '/')) {
            Storage::disk('public')->delete($c);
        }
    }

    public function index()
    {
        $books = Book::latest()->paginate(20);

        return view('admin.index', compact('books'));
    }

    public function create()
    {
        return view('admin.form', ['book' => new Book(['cover_color' => '#1f3a2c', 'text_color' => '#e8d3a2'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $link = $data['cover_link'] ?? null;
        unset($data['cover_link']);
        if ($link) {
            $data['cover_image'] = $link;
        }
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        Book::create($data);

        return redirect()->route('admin.index')->with('status', 'Kitab əlavə olundu.');
    }

    public function edit(Book $book)
    {
        return view('admin.form', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate($this->rules());
        $link = $data['cover_link'] ?? null;
        unset($data['cover_link']);
        if ($link) {
            $data['cover_image'] = $link;
        }
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('cover_image')) {
            $this->deleteLocalCover($book);
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        } elseif (! $link) {
            unset($data['cover_image']);
        }

        $book->update($data);

        return redirect()->route('admin.index')->with('status', 'Kitab yeniləndi.');
    }

    public function destroy(Book $book)
    {
        $this->deleteLocalCover($book);
        $book->delete();

        return redirect()->route('admin.index')->with('status', 'Kitab silindi.');
    }
}
