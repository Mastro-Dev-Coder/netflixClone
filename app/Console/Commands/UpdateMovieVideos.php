<?php

namespace App\Console\Commands;

use App\Models\Movie;
use Illuminate\Console\Command;

class UpdateMovieVideos extends Command
{
    protected $signature = 'movies:update-videos {--dry-run : Show what would be updated without making changes}';

    protected $description = 'Aggiorna i video di tutti i film con video di esempio reali da Google';

    public function handle(): int
    {
        $this->info('Aggiornamento video dei film in corso...');

        // Sample video URLs from Google (free to use)
        $videoUrls = [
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

        $movies = Movie::all();
        $count = 0;

        if ($this->option('dry-run')) {
            $this->info('Modalità dry-run: nessuna modifica effettuata.');
            foreach ($movies as $movie) {
                $newVideoUrl = $videoUrls[$count % count($videoUrls)];
                $this->line("Film ID {$movie->id}: {$movie->title} -> {$newVideoUrl}");
                $count++;
            }
            $this->info("Totale film che verrebbero aggiornati: {$count}");
            return Command::SUCCESS;
        }

        foreach ($movies as $movie) {
            $newVideoUrl = $videoUrls[$count % count($videoUrls)];
            $movie->update(['video_url' => $newVideoUrl]);
            $this->line("Film ID {$movie->id}: {$movie->title} aggiornato");
            $count++;
        }

        $this->info("Completato! {$count} film aggiornati con video di esempio.");

        return Command::SUCCESS;
    }
}
