<?php

namespace App\Http\Controllers;

use App\Models\ReadingSession;
use App\Models\User;
use App\Models\UserBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReadingController extends Controller
{
    // Birgə oxu səhifəsi
    public function index()
    {
        return view('birge.index');
    }

    // Taymer başlayanda: istifadəçi "oxuyur" siyahısına düşür
    public function start(Request $request)
    {
        $data = $request->validate([
            'minutes' => ['required', 'integer', 'between:1,240'],
            'book_id' => ['nullable', 'integer', 'exists:books,id'],
        ]);

        ReadingSession::updateOrCreate(
            ['user_id' => $request->user()->id],
            ['book_id' => $data['book_id'] ?? null, 'ends_at' => now()->addMinutes($data['minutes'])]
        );

        return response()->json(['ok' => true]);
    }

    // Fasilə və ya sıfırlama: siyahıdan çıxır
    public function stop(Request $request)
    {
        ReadingSession::where('user_id', $request->user()->id)->delete();

        return response()->json(['ok' => true]);
    }

    // İndi kim oxuyur (JSON)
    public function live(Request $request)
    {
        $sessions = ReadingSession::with(['user', 'book'])
            ->where('ends_at', '>', now())
            ->latest('updated_at')
            ->get();

        $bookId = (int) $request->query('book');

        $readers = [];
        if (auth()->check()) {
            foreach ($sessions->take(20) as $s) {
                $readers[] = [
                    'name' => Str::before($s->user->name, ' '),
                    'book' => $s->book->title ?? null,
                    'left' => max(1, (int) ceil(($s->ends_at->timestamp - now()->timestamp) / 60)),
                ];
            }
        }

        return response()->json([
            'total'     => $sessions->count(),
            'same_book' => $bookId ? $sessions->where('book_id', $bookId)->count() : 0,
            'readers'   => $readers,
        ]);
    }

    // Ayın liderləri: bu ay ən çox "Oxudum" qeyd edənlər
    public function leaders()
    {
        $rows = UserBook::select('user_id', DB::raw('count(*) as total'))
            ->where('status', 'read')
            ->whereBetween('finished_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $users = User::whereIn('id', $rows->pluck('user_id'))->get()->keyBy('id');

        return view('birge.leaders', compact('rows', 'users'));
    }
}
