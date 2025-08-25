<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;
use Livewire\WithPagination;

class PostsArticle extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $query = '';            // Untuk pencarian umum
    public $categorySlug = '';     // Untuk filter berdasarkan kategori
    public $authorUsername = '';   // Untuk filter berdasarkan penulis

    /**
     * Terima parameter dari URL jika ada.
     */
    public function mount($authorUsername = null, $categorySlug = null)
    {
        if ($authorUsername) {
            $this->authorUsername = $authorUsername;
        }

        if ($categorySlug) {
            $this->categorySlug = $categorySlug;
        }
    }

    /**
     * Reset halaman saat pencarian berubah.
     */
    public function updatingQuery()
    {
        $this->resetPage();
    }

    /**
     * Render komponen Livewire.
     */
    public function render()
    {
        $postsQuery = Article::query()
            ->where('status', 'published')
            ->where('published_at', '<=', now());

        // Filter berdasarkan kategori jika ada
        if ($this->categorySlug) {
            $postsQuery->whereHas('category', function ($q) {
                $q->where('slug', $this->categorySlug);
            });
        }

        // Filter berdasarkan penulis jika ada
        if ($this->authorUsername) {
            $postsQuery->whereHas('author', function ($q) {
                $q->where('username', $this->authorUsername); // gunakan username
            });
        }

        // Filter berdasarkan kata kunci pencarian
        if ($this->query) {
            $postsQuery->where(function ($query) {
                $query->where('title', 'like', '%' . $this->query . '%')
                    ->orWhereHas('author', function ($q) {
                        $q->where('username', 'like', '%' . $this->query . '%'); // diperbaiki dari 'name' ke 'username'
                    })
                    ->orWhereHas('category', function ($q) {
                        $q->where('name', 'like', '%' . $this->query . '%'); // ini tetap 'name'
                    });
            });
        }

        $posts = $postsQuery->latest()->paginate(8);

        return view('livewire.posts-article', ['posts' => $posts]);
    }
}
