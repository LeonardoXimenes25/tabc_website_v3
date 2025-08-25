<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ArticleController extends Controller
{
    /**
     * Menampilkan daftar artikel dengan pagination.
     */
    public function index()
    {
        $posts = Article::with(['author', 'category'])
            ->where('status', 'published')
            ->where('published_at', '<=', Carbon::now())
            ->latest()
            ->paginate(8);

        return view('articles.posts', compact('posts'));
    }

    /**
     * Menampilkan detail artikel berdasarkan slug.
     */
    public function show($slug)
    {
        $post = Article::with([
            'author',
            'category',
            'comments' => function ($query) {
                $query->whereNull('parent_id')
                      ->with(['user', 'replies' => function($q) {
                          $q->with('user')->orderBy('created_at')->limit(5);
                      }]);
            }
        ])
        ->where('slug', $slug)
        ->where('status', 'published')
        ->where('published_at', '<=', Carbon::now())
        ->firstOrFail();

        $relatedPosts = Article::where('id', '!=', $post->id)
            ->where('status', 'published')
            ->where('published_at', '<=', Carbon::now())
            ->latest()
            ->take(4)
            ->with(['author', 'category'])
            ->get();

        return view('articles.show', compact('post', 'relatedPosts'));
    }

    /**
     * Menampilkan artikel berdasarkan penulis.
     */
    public function postsByAuthor($username)
    {
        $author = User::where('username', $username)->firstOrFail();

        $posts = $author->articles()
            ->where('status', 'published')
            ->where('published_at', '<=', Carbon::now())
            ->with('category')
             ->latest()
            ->paginate(8);

        return view('articles.posts', [
            'title' => "Artikel oleh $author->name",
            'posts' => $posts,
        ]);
    }

    /**
     * Menampilkan artikel berdasarkan kategori.
     */
    public function postsByCategory($slug)
    {
        $posts = Article::whereHas('category', function($query) use ($slug) {
                $query->where('slug', $slug);
            })
            ->where('status', 'published')
            ->where('published_at', '<=', Carbon::now())
            ->with('author', 'category')
            ->latest()
            ->paginate(10);

        return view('articles.posts', [
            'posts' => $posts
        ]);
    }
}
