<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class MovieController extends Controller
{
    public function index()
    {
        $featuredMovies = Movie::query()
            ->where('is_featured', true)
            ->latest()
            ->take(5)
            ->get();

        if ($featuredMovies->isEmpty()) {
            $featuredMovies = Movie::query()
                ->latest()
                ->take(5)
                ->get();
        }

        $fallbackFeatured = $featuredMovies->first();

        $categories = Category::query()
            ->with([
                'movies' => function ($query): void {
                    $query->latest()->take(24);
                },
            ])
            ->get();

        return view('home', compact('featuredMovies', 'fallbackFeatured', 'categories'));
    }

    public function series()
    {
        return $this->browseCatalog(
            mode: 'series',
            title: 'Serie TV',
            subtitle: 'Storie lunghe da vivere episodio dopo episodio.',
            badge: 'SERIE'
        );
    }

    public function movies()
    {
        return $this->browseCatalog(
            mode: 'movies',
            title: 'Film',
            subtitle: 'Prime visioni, cult e grandi classici da riscoprire.',
            badge: 'FILM'
        );
    }

    public function trending()
    {
        return $this->browseCatalog(
            mode: 'trending',
            title: 'Nuovi e Popolari',
            subtitle: 'I titoli che stanno conquistando tutti in questo momento.',
            badge: 'TRENDING'
        );
    }

    public function search(Request $request)
    {
        $term = trim((string) $request->query('q', ''));

        $query = Movie::query()
            ->with('category')
            ->latest();

        if ($term !== '') {
            $query->where(function (Builder $builder) use ($term): void {
                $builder
                    ->where('title', 'like', '%' . $term . '%')
                    ->orWhere('description', 'like', '%' . $term . '%')
                    ->orWhere('cast', 'like', '%' . $term . '%')
                    ->orWhere('director', 'like', '%' . $term . '%');
            });
        }

        $movies = $query->paginate(24)->withQueryString();

        return view('browse', [
            'pageTitle' => 'Ricerca',
            'pageSubtitle' => $term === ''
                ? 'Cerca nel catalogo per titolo, cast o regista.'
                : 'Risultati per "' . $term . '"',
            'badge' => 'CATALOGO',
            'featured' => $movies->first(),
            'categories' => collect(),
            'movies' => $movies,
            'mode' => 'search',
            'searchTerm' => $term,
        ]);
    }

    public function mylist()
    {
        $user = Auth::user();

        $movies = Movie::query()
            ->whereHas('movieLists', function (Builder $query) use ($user): void {
                $query
                    ->where('user_id', $user->id)
                    ->where('type', 'my_list');
            })
            ->latest()
            ->get();

        return view('mylist', compact('movies'));
    }

    public function watch(Movie $movie)
    {
        $relatedMovies = Movie::query()
            ->where('id', '!=', $movie->id)
            ->where('category_id', $movie->category_id)
            ->latest()
            ->take(8)
            ->get();

        if ($relatedMovies->isEmpty()) {
            $relatedMovies = Movie::query()
                ->where('id', '!=', $movie->id)
                ->latest()
                ->take(8)
                ->get();
        }

        return view('watch', compact('movie', 'relatedMovies'));
    }

    private function browseCatalog(string $mode, string $title, string $subtitle, string $badge)
    {
        $featured = $this->movieScopeForMode(Movie::query(), $mode)
            ->where('is_featured', true)
            ->latest()
            ->first()
            ?? $this->movieScopeForMode(Movie::query(), $mode)->latest()->first()
            ?? Movie::query()->latest()->first();

        $categories = Category::query()
            ->with([
                'movies' => function ($query) use ($mode): void {
                    $this->movieScopeForMode($query, $mode)->latest()->take(24);
                },
            ])
            ->get()
            ->filter(fn(Category $category) => $category->movies->isNotEmpty())
            ->values();

        $movies = collect();
        if ($mode === 'trending') {
            $movies = Movie::query()
                ->latest()
                ->take(24)
                ->get();
        }

        return view('browse', [
            'pageTitle' => $title,
            'pageSubtitle' => $subtitle,
            'badge' => $badge,
            'featured' => $featured,
            'categories' => $categories,
            'movies' => $movies,
            'mode' => $mode,
            'searchTerm' => null,
        ]);
    }

    /**
     * @param  Builder|Relation  $query
     * @return Builder|Relation
     */
    private function movieScopeForMode($query, string $mode)
    {
        if ($mode === 'series') {
            return $query->whereHas('category', function (Builder $category): void {
                $category->whereRaw('LOWER(name) like ?', ['%serie%']);
            });
        }

        if ($mode === 'movies') {
            return $query->whereHas('category', function (Builder $category): void {
                $category
                    ->whereRaw('LOWER(name) not like ?', ['%serie%'])
                    ->whereRaw('LOWER(name) not like ?', ['%tv%']);
            });
        }

        return $query;
    }
}
