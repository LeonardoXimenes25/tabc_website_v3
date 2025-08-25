<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\SongComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SongCommentController extends Controller
{
    /**
     * Simpan komentar utama untuk artikel.
     */
    public function store(Request $request, Song $song)
    {
        $this->validateComment($request);

        if (!Auth::check()) {
            return redirect()->route('login')->with('warning', 'Ita presija login atu komentariu.');
        }

        SongComment::create([
            'song_id' => $song->id,
            'author_id'  => Auth::id(),
            'body'       => $request->body,
            'parent_id'  => null, // komentar utama
        ]);

        return back()->with('success', 'Komentariu susesu aumenta.');
    }

    /**
     * Simpan balasan dari komentar tertentu.
     */
    public function reply(Request $request, Song $song, SongComment $comment)
    {
        $this->validateComment($request);

        if (!Auth::check()) {
            return redirect()->route('login')->with('warning', 'Ita presija login atu halo replay.');
        }

        SongComment::create([
            'song_id' => $song->id,
            'author_id'  => Auth::id(),
            'body'       => $request->body,
            'parent_id'  => $comment->id, // balasan ke komentar
        ]);

        return back()->with('success', 'Replay komentariu susesu.');
    }

    /**
     * Validasi isi komentar.
     */
    protected function validateComment(Request $request)
    {
        Validator::make($request->all(), [
            'body' => ['required', 'min:3'],
        ])->validate();
    }
}
