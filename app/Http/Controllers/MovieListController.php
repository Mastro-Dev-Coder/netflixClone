<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\MovieList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MovieListController extends Controller
{
    public function addToList(Request $request)
    {
        $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'type' => 'required|in:my_list,like,favorite',
        ]);

        $user = Auth::user();
        
        $exists = MovieList::where('user_id', $user->id)
            ->where('movie_id', $request->movie_id)
            ->where('type', $request->type)
            ->first();

        if ($exists) {
            $exists->delete();
            return response()->json([
                'success' => true,
                'message' => 'Rimosso dalla lista',
                'action' => 'removed'
            ]);
        }

        MovieList::create([
            'user_id' => $user->id,
            'movie_id' => $request->movie_id,
            'type' => $request->type,
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Aggiunto alla lista',
            'action' => 'added'
        ]);
    }

    public function checkStatus($movieId)
    {
        if (!Auth::check()) {
            return response()->json([
                'in_list' => false,
                'liked' => false,
            ]);
        }

        $user = Auth::user();
        
        $inList = MovieList::where('user_id', $user->id)
            ->where('movie_id', $movieId)
            ->where('type', 'my_list')
            ->exists();
            
        $liked = MovieList::where('user_id', $user->id)
            ->where('movie_id', $movieId)
            ->where('type', 'like')
            ->exists();

        return response()->json([
            'in_list' => $inList,
            'liked' => $liked,
        ]);
    }

    public function myList()
    {
        $user = Auth::user();
        $movies = Movie::whereHas('movieLists', function($query) use ($user) {
            $query->where('user_id', $user->id)->where('type', 'my_list');
        })->get();

        return view('mylist', compact('movies'));
    }

    public function liked()
    {
        $user = Auth::user();
        $movies = Movie::whereHas('movieLists', function($query) use ($user) {
            $query->where('user_id', $user->id)->where('type', 'like');
        })->get();

        return view('mylist', compact('movies'));
    }
}
