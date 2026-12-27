<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Club;
use App\Models\ClubMessage;
use Illuminate\Http\Request;

class ClubController extends Controller
{
    public function index()
    {
        $clubs = Club::with('book')->withCount('members')->latest()->get();

        return view('clubs.index', compact('clubs'));
    }

    public function create()
    {
        $books = Book::orderBy('title')->get(['id', 'title']);

        return view('clubs.create', compact('books'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'min:3', 'max:60'],
            'description' => ['nullable', 'string', 'max:300'],
            'book_id'     => ['nullable', 'integer', 'exists:books,id'],
        ]);

        $club = Club::create($data + ['owner_id' => $request->user()->id]);
        $club->members()->attach($request->user()->id);

        return redirect()->route('clubs.show', $club)->with('status', 'Klub yaradıldı.');
    }

    public function show(Club $club)
    {
        $club->load('book', 'owner');
        $members = $club->members()->get();
        $messages = $club->messages()->with('user')->latest()->take(50)->get()->reverse()->values();
        $isMember = auth()->check() && $members->contains('id', auth()->id());

        return view('clubs.show', compact('club', 'members', 'messages', 'isMember'));
    }

    public function join(Request $request, Club $club)
    {
        $club->members()->syncWithoutDetaching([$request->user()->id]);

        return back()->with('status', 'Klubə qoşuldun.');
    }

    public function leave(Request $request, Club $club)
    {
        if ($club->owner_id === $request->user()->id) {
            return back()->with('status', 'Klubun sahibi klubdan çıxa bilməz. İstəsən klubu sil.');
        }

        $club->members()->detach($request->user()->id);

        return back()->with('status', 'Klubdan çıxdın.');
    }

    public function message(Request $request, Club $club)
    {
        abort_unless($club->members()->where('users.id', $request->user()->id)->exists(), 403, 'Mesaj yazmaq üçün klubə qoşul.');

        $data = $request->validate(['body' => ['required', 'string', 'max:500']]);

        $club->messages()->create(['user_id' => $request->user()->id, 'body' => $data['body']]);

        return back();
    }

    public function deleteMessage(Request $request, Club $club, ClubMessage $message)
    {
        abort_unless($message->club_id === $club->id, 404);
        abort_unless($message->user_id === $request->user()->id || $request->user()->is_admin, 403);

        $message->delete();

        return back();
    }

    public function destroy(Request $request, Club $club)
    {
        abort_unless($club->owner_id === $request->user()->id || $request->user()->is_admin, 403);

        $club->delete();

        return redirect()->route('clubs.index')->with('status', 'Klub silindi.');
    }
}
