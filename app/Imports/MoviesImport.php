<?php

namespace App\Imports;

use App\Models\Movie;
use App\Models\Category;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class MoviesImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        $categoryName = $row['categoria'] ?? $row['category'] ?? 'Film';
        $category = Category::where('name', $categoryName)->first();

        if (!$category) {
            $category = Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName)
            ]);
        }

        $slug = $row['slug'] ?? Str::slug($row['titolo'] ?? $row['title'] ?? 'movie');

        return new Movie([
            'title' => $row['titolo'] ?? $row['title'] ?? 'Untitled',
            'slug' => $slug,
            'category_id' => $category->id,
            'thumbnail' => $row['thumbnail'] ?? $row['miniatura'] ?? $row['poster'] ?? '',
            'video_url' => $row['video_url'] ?? $row['video'] ?? $row['video_url'] ?? '',
            'description' => $row['descrizione'] ?? $row['description'] ?? '',
            'year' => $row['anno'] ?? $row['year'] ?? date('Y'),
            'duration' => $row['durata'] ?? $row['duration'] ?? null,
            'is_featured' => in_array(strtolower($row['featured'] ?? $row['in_evidenza'] ?? 'no'), ['yes', 'si', 'true', '1']),
        ]);
    }

    public function rules(): array
    {
        return [
            'titolo' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'thumbnail' => 'nullable|url',
            'miniatura' => 'nullable|url',
            'poster' => 'nullable|url',
            'video_url' => 'nullable|url',
            'video' => 'nullable|url',
            'descrizione' => 'nullable|string',
            'description' => 'nullable|string',
            'anno' => 'nullable|integer|min:1900|max:2100',
            'year' => 'nullable|integer|min:1900|max:2100',
            'durata' => 'nullable|integer|min:1',
            'duration' => 'nullable|integer|min:1',
            'featured' => 'nullable|string|max:10',
            'in_evidenza' => 'nullable|string|max:10',
            'slug' => 'nullable|string|max:255',
        ];
    }
}
