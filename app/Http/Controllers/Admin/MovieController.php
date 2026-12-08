<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Category;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\MoviesImport;
use App\Exports\MoviesExport;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::with('category')->latest()->paginate(10);
        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.movies.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:movies,slug',
            'category_id' => 'required|exists:categories,id',
            'thumbnail' => 'required|url',
            'video_url' => 'required|url',
            'description' => 'nullable|string',
            'year' => 'nullable|integer',
            'duration' => 'nullable|integer',
        ]);

        Movie::create([
            'title' => $request->title,
            'slug' => $request->slug,
            'category_id' => $request->category_id,
            'thumbnail' => $request->thumbnail,
            'video_url' => $request->video_url,
            'description' => $request->description,
            'year' => $request->year ?? date('Y'),
            'duration' => $request->duration,
            'is_featured' => $request->has('is_featured'),
            'status' => $request->status ?? 'publish',
            'rating' => $request->rating ?? 0,
            'tags' => $request->tags ?? '',
            'director' => $request->director ?? '',
            'cast' => $request->cast ?? '',
        ]);

        return redirect()->route('admin.movies.index')->with('success', 'Film aggiunto con successo!');
    }

    public function edit(Movie $movie)
    {
        $categories = Category::all();
        return view('admin.movies.edit', compact('movie', 'categories'));
    }

    public function update(Request $request, Movie $movie)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:movies,slug,' . $movie->id,
            'category_id' => 'required|exists:categories,id',
            'thumbnail' => 'required|url',
            'video_url' => 'required|url',
            'description' => 'nullable|string',
            'year' => 'nullable|integer',
            'duration' => 'nullable|integer',
        ]);

        $movie->update([
            'title' => $request->title,
            'slug' => $request->slug,
            'category_id' => $request->category_id,
            'thumbnail' => $request->thumbnail,
            'video_url' => $request->video_url,
            'description' => $request->description,
            'year' => $request->year ?? date('Y'),
            'duration' => $request->duration,
            'is_featured' => $request->has('is_featured'),
            'status' => $request->status ?? 'publish',
            'rating' => $request->rating ?? 0,
            'tags' => $request->tags ?? '',
            'director' => $request->director ?? '',
            'cast' => $request->cast ?? '',
        ]);

        return redirect()->route('admin.movies.index')->with('success', 'Film aggiornato con successo!');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();
        return redirect()->route('admin.movies.index')->with('success', 'Film rimosso con successo!');
    }

    // Import/Export Methods
    public function importView()
    {
        return view('admin.movies.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls|max:10240',
        ]);

        try {
            Excel::import(new MoviesImport(), $request->file('file'));
            return redirect()->route('admin.movies.index')->with('success', 'Film importati con successo!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Errore durante l\'importazione: ' . $e->getMessage());
        }
    }

    public function export(Request $request)
    {
        $format = $request->get('format', 'xlsx');
        $example = $request->get('example', false);
        
        // If example is requested, return a template file
        if ($example) {
            return $this->exportExample($format);
        }

        $filename = 'movies_' . date('Y-m-d_His');

        switch ($format) {
            case 'csv':
                return Excel::download(new MoviesExport(), $filename . '.csv', \Maatwebsite\Excel\Excel::CSV);
            case 'xls':
                return Excel::download(new MoviesExport(), $filename . '.xls', \Maatwebsite\Excel\Excel::XLS);
            default:
                return Excel::download(new MoviesExport(), $filename . '.xlsx');
        }
    }

    private function exportExample($format)
    {
        // Create example data
        $exampleData = [
            [
                'Titolo' => 'Esempio Film 1',
                'Slug' => 'esempio-film-1',
                'Categoria' => 'Film',
                'Thumbnail (URL)' => 'https://example.com/poster1.jpg',
                'Video URL' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
                'Descrizione' => 'Questo è un esempio di descrizione per un film.',
                'Anno' => date('Y'),
                'Durata (min)' => 120,
                'Featured' => 'Sì',
                'Data Creazione' => date('Y-m-d H:i:s'),
            ],
            [
                'Titolo' => 'Esempio Film 2',
                'Slug' => 'esempio-film-2',
                'Categoria' => 'Serie TV',
                'Thumbnail (URL)' => 'https://example.com/poster2.jpg',
                'Video URL' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4',
                'Descrizione' => 'Un altro esempio di film.',
                'Anno' => date('Y') - 1,
                'Durata (min)' => 90,
                'Featured' => 'No',
                'Data Creazione' => date('Y-m-d H:i:s'),
            ],
        ];

        // Export as collection
        return Excel::download(new \App\Exports\MoviesExport(), 'esempio_film.' . $format);
    }
}
