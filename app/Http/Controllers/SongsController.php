<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Song;
use App\Models\Artist;
use App\Models\CategorySong;
use Illuminate\Http\Request;

class SongsController extends Controller
{
    public function index(Request $request)
    {
        $query = Song::with(['author', 'categorysong'])
            ->where('status', 'published')
            ->where('published_at', '<=', Carbon::now());

        // Jika ada pencarian
        if ($request->has('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhereHas('artists', function ($artistQuery) use ($search) {
                      $artistQuery->where('name', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('categorysong', function ($categoryQuery) use ($search) {
                      $categoryQuery->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        $songs = $query->latest()->paginate(8);

        return view('lyrics.songs', compact('songs'));
    }

    public function show($slug)
    {
        $song = Song::with([
            'artists',
            'author',
            'categorysong',
            'comments' => function ($query) {
                $query->whereNull('parent_id')
                      ->with(['user', 'replies' => function ($q) {
                          $q->with('user')->orderBy('created_at')->limit(5);
                      }]);
            }
        ])
        ->where('slug', $slug)
        ->where('status', 'published')
        ->where('published_at', '<=', Carbon::now())
        ->firstOrFail();

        $relatedPosts = Song::where('id', '!=', $song->id)
            ->where('status', 'published')
            ->where('published_at', '<=', Carbon::now())
            ->latest()
            ->take(4)
            ->with(['author', 'categorysong'])
            ->get();

        return view('lyrics.show', compact('song', 'relatedPosts'));
    }

    public function postsByArtist($artistSlug)
    {
        $artist = Artist::where('slug', $artistSlug)->firstOrFail();

        $songs = Song::whereHas('artists', function ($query) use ($artistSlug) {
            $query->where('slug', $artistSlug);
        })
        ->with('categorysong')
        ->latest()
        ->paginate(10);

        return view('lyrics.songs', [
            'title' => "Pujian oleh " . $artist->name,
            'songs' => $songs,
            'artist' => $artist,
        ]);
    }

    public function postsByCategory($slug)
    {
        $songs = Song::whereHas('categorysong', function ($query) use ($slug) {
            $query->where('slug', $slug);
        })
        ->with('author', 'categorysong')
        ->latest()
        ->paginate(10);

        return view('lyrics.songs', [
            'songs' => $songs,
            'categorySlug' => $slug,
        ]);
    }
}
