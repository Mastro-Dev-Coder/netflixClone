<?php

namespace App\Exports;

use App\Models\Movie;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MoviesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Movie::with('category')->get();
    }

    public function headings(): array
    {
        return [
            'Titolo',
            'Slug',
            'Categoria',
            'Thumbnail (URL)',
            'Video URL',
            'Descrizione',
            'Anno',
            'Durata (min)',
            'Featured',
            'Data Creazione',
        ];
    }

    public function map($movie): array
    {
        return [
            $movie->title,
            $movie->slug,
            $movie->category->name ?? 'N/A',
            $movie->thumbnail,
            $movie->video_url,
            $movie->description,
            $movie->year,
            $movie->duration,
            $movie->is_featured ? 'Sì' : 'No',
            $movie->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
