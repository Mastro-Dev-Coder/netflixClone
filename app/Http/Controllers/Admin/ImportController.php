<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Category;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ImportController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $settings = [
            'tmdb_api_key' => Setting::getValue('tmdb_api_key', ''),
            'omdb_api_key' => Setting::getValue('omdb_api_key', ''),
        ];

        $results = session('search_results', []);

        return view('admin.import.index', compact('categories', 'settings', 'results'));
    }

    public function saveApiKeys(Request $request)
    {
        $request->validate([
            'tmdb_api_key' => 'nullable|string',
            'omdb_api_key' => 'nullable|string',
        ]);

        Setting::updateOrCreate(['key' => 'tmdb_api_key'], ['value' => $request->tmdb_api_key]);
        Setting::updateOrCreate(['key' => 'omdb_api_key'], ['value' => $request->omdb_api_key]);

        return back()->with('success', 'Chiavi API salvate!');
    }

    public function search(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:2',
            'source' => 'required|in:tmdb,omdb',
        ]);

        $results = [];
        $query = $request->input('query');

        $tmdbApiKey = Setting::getValue('tmdb_api_key', '');
        $omdbApiKey = Setting::getValue('omdb_api_key', '');

        if ($request->source === 'tmdb' && $tmdbApiKey) {
            try {
                $response = Http::get("https://api.themoviedb.org/3/search/movie", [
                    'api_key' => $tmdbApiKey,
                    'query' => $query,
                    'language' => 'it-IT',
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    foreach ($data['results'] ?? [] as $movie) {
                        $results[] = [
                            'id' => $movie['id'],
                            'title' => $movie['title'],
                            'year' => isset($movie['release_date']) ? substr($movie['release_date'], 0, 4) : '',
                            'overview' => $movie['overview'] ?? '',
                            'poster' => $movie['poster_path'] ? 'https://image.tmdb.org/t/p/w500' . $movie['poster_path'] : '',
                            'source' => 'tmdb',
                        ];
                    }
                }
            } catch (\Exception $e) {
                return back()->with('error', 'Errore TMDB: ' . $e->getMessage());
            }
        } elseif ($request->source === 'omdb') {
            if (empty($omdbApiKey)) {
                return back()->with('error', 'Chiave API OMDb non configurata. Salvala prima di cercare.');
            }

            try {
                $searchUrl = "https://www.omdbapi.com/?apikey=" . $omdbApiKey . "&s=" . urlencode($query);
                $response = Http::get($searchUrl);

                if ($response->successful()) {
                    $data = $response->json();

                    // Check for API errors
                    if (isset($data['Response']) && $data['Response'] === 'False') {
                        $errorMsg = $data['Error'] ?? 'Nessun risultato trovato';
                        return back()->with('info', $errorMsg);
                    }

                    if (isset($data['Search'])) {
                        foreach ($data['Search'] as $movie) {
                            $results[] = [
                                'id' => $movie['imdbID'],
                                'title' => $movie['Title'],
                                'year' => $movie['Year'] ?? '',
                                'overview' => '',
                                'poster' => $movie['Poster'] !== 'N/A' ? $movie['Poster'] : '',
                                'source' => 'omdb',
                            ];
                        }
                    }
                }
            } catch (\Exception $e) {
                return back()->with('error', 'Errore OMDb: ' . $e->getMessage());
            }
        } else {
            return back()->with('error', 'Seleziona un\'origine valida con API key configurata.');
        }

        if (empty($results)) {
            return back()->with('info', 'Nessun risultato trovato per: ' . $query);
        }

        $categories = Category::all();
        $settings = [
            'tmdb_api_key' => $tmdbApiKey,
            'omdb_api_key' => $omdbApiKey,
        ];
        session()->put('search_results', $results);

        return view('admin.import.index', compact('categories', 'settings', 'results'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
        ]);

        $imported = 0;
        $errors = [];

        // Sample video URLs pool (free to use from Google)
        $sampleVideoUrls = [
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerFun.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoyrides.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerMeltdowns.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/Sintel.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/SubaruOutbackOnStreetAndDirt.mp4',
            'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/TearsOfSteel.mp4',
        ];

        // Custom video URL provided by user, or null to use sample videos
        $customVideoUrl = $request->filled('video_url') ? $request->video_url : null;
        $useSampleVideos = $request->boolean('use_sample_videos', true);

        // Import from manual list
        if ($request->has('movies')) {
            $lines = explode("\n", $request->movies);

            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) continue;

                $parts = explode('|', $line);

                if (count($parts) >= 2) {
                    $title = trim($parts[0]);
                    $thumbnail = isset($parts[1]) ? trim($parts[1]) : '';
                    $videoUrl = isset($parts[2]) ? trim($parts[2]) : '';
                    $description = isset($parts[3]) ? trim($parts[3]) : '';

                    if (!Movie::where('title', $title)->exists()) {
                        // Determine video URL
                        $finalVideoUrl = '';
                        if (!empty($videoUrl)) {
                            $finalVideoUrl = $videoUrl;
                        } elseif ($customVideoUrl) {
                            $finalVideoUrl = $customVideoUrl;
                        } elseif ($useSampleVideos) {
                            $finalVideoUrl = $sampleVideoUrls[array_rand($sampleVideoUrls)];
                        } else {
                            $finalVideoUrl = 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4';
                        }

                        Movie::create([
                            'title' => $title,
                            'slug' => Str::slug($title),
                            'description' => $description,
                            'thumbnail' => $thumbnail ?: 'https://via.placeholder.com/300x450',
                            'video_url' => $finalVideoUrl,
                            'category_id' => $request->category_id,
                            'is_featured' => false,
                            'year' => (int) date('Y'),
                        ]);
                        $imported++;
                    }
                }
            }
        }

        // Import from search results
        if ($request->has('selected_movies')) {
            foreach ($request->selected_movies as $movieData) {
                $data = json_decode($movieData, true);

                if (!Movie::where('title', $data['title'])->exists()) {
                    // Determine video URL
                    $finalVideoUrl = '';
                    if ($customVideoUrl) {
                        $finalVideoUrl = $customVideoUrl;
                    } elseif ($useSampleVideos) {
                        $finalVideoUrl = $sampleVideoUrls[array_rand($sampleVideoUrls)];
                    } else {
                        $finalVideoUrl = 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4';
                    }

                    Movie::create([
                        'title' => $data['title'],
                        'slug' => Str::slug($data['title']),
                        'description' => $data['overview'] ?? '',
                        'thumbnail' => $data['poster'] ?: 'https://via.placeholder.com/300x450',
                        'video_url' => $finalVideoUrl,
                        'category_id' => $request->category_id,
                        'is_featured' => false,
                        'year' => is_numeric($data['year']) ? (int) $data['year'] : (int) substr($data['year'], 0, 4),
                    ]);
                    $imported++;
                }
            }
        }

        session()->forget('search_results');

        if ($imported > 0) {
            return redirect()->route('admin.import.index')->with('success', "Importati $imported film con successo!");
        }

        return redirect()->route('admin.import.index')->with('info', 'Nessun nuovo film da importare.');
    }

    public function fetchTmdbDetails(Request $request)
    {
        $movieId = $request->movie_id;
        $tmdbApiKey = Setting::getValue('tmdb_api_key', '');

        try {
            $response = Http::get("https://api.themoviedb.org/3/movie/{$movieId}", [
                'api_key' => $tmdbApiKey,
                'language' => 'it-IT',
            ]);

            if ($response->successful()) {
                return response()->json($response->json());
            }

            return response()->json(['error' => 'Errore nel recupero dettagli'], 400);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // Search OMDb for autocomplete in movie create form
    public function searchOmdb(Request $request)
    {
        \Log::info('OMDB Search called', ['query' => $request->query('query')]);
        
        $query = $request->query('query');
        if (!$query || strlen($query) < 2) {
            return response()->json(['error' => 'Query troppo corta'], 400);
        }

        $omdbApiKey = Setting::getValue('omdb_api_key', env('OMDB_API_KEY', ''));
        \Log::info('OMDB API Key found', ['key' => $omdbApiKey ? 'set' : 'not set']);

        if (empty($omdbApiKey)) {
            return response()->json(['error' => 'Chiave API OMDb non configurata'], 400);
        }

        try {
            $searchUrl = "https://www.omdbapi.com/?apikey=" . $omdbApiKey . "&s=" . urlencode($query);
            \Log::info('OMDB URL', ['url' => $searchUrl]);
            
            $response = Http::get($searchUrl);
            \Log::info('OMDB Response status', ['status' => $response->status()]);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['Response']) && $data['Response'] === 'False') {
                    return response()->json(['results' => [], 'error' => $data['Error'] ?? 'Nessun risultato']);
                }

                $results = [];
                if (isset($data['Search'])) {
                    foreach ($data['Search'] as $movie) {
                        $results[] = [
                            'imdb_id' => $movie['imdbID'],
                            'title' => $movie['Title'],
                            'year' => $movie['Year'] ?? '',
                            'poster' => $movie['Poster'] !== 'N/A' ? $movie['Poster'] : '',
                            'type' => $movie['Type'] ?? 'movie',
                        ];
                    }
                }

                return response()->json(['results' => $results]);
            }

            return response()->json(['error' => 'Errore nella ricerca'], 400);
        } catch (\Exception $e) {
            \Log::error('OMDB Search error', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // Get full OMDb details for a movie
    public function getOmdbDetails(Request $request)
    {
        $request->validate([
            'imdb_id' => 'required|string',
        ]);

        $omdbApiKey = Setting::getValue('omdb_api_key', env('OMDB_API_KEY', ''));

        if (empty($omdbApiKey)) {
            return response()->json(['error' => 'Chiave API OMDb non configurata'], 400);
        }

        try {
            $imdbId = $request->input('imdb_id');
            $searchUrl = "https://www.omdbapi.com/?apikey=" . $omdbApiKey . "&i=" . urlencode($imdbId) . "&plot=full";
            $response = Http::get($searchUrl);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['Response']) && $data['Response'] === 'False') {
                    return response()->json(['error' => $data['Error'] ?? 'Errore'], 400);
                }

                return response()->json([
                    'title' => $data['Title'] ?? '',
                    'year' => isset($data['Year']) ? (int) substr($data['Year'], 0, 4) : date('Y'),
                    'description' => $data['Plot'] ?? '',
                    'poster' => $data['Poster'] !== 'N/A' ? $data['Poster'] : '',
                    'director' => $data['Director'] ?? '',
                    'cast' => $data['Actors'] ?? '',
                    'genre' => $data['Genre'] ?? '',
                    'rating' => isset($data['imdbRating']) && $data['imdbRating'] !== 'N/A' ? (float) $data['imdbRating'] * 10 : 0,
                    'duration' => isset($data['Runtime']) ? (int) str_replace(' min', '', $data['Runtime']) : null,
                ]);
            }

            return response()->json(['error' => 'Errore nel recupero dettagli'], 400);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
