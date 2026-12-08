<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            // Trailer (YouTube/Vimeo URL)
            $table->string('trailer_url')->nullable()->after('video_url');
            $table->string('trailer_type')->nullable()->after('trailer_url'); // 'youtube' or 'vimeo'
            
            // Series support
            $table->boolean('is_series')->default(false)->after('trailer_type');
            $table->integer('season_count')->default(0)->after('is_series');
            $table->integer('episode_count')->default(0)->after('season_count');
            $table->string('publish_date')->nullable()->after('episode_count'); // e.g. "2024-"
            
            // Quality options
            $table->string('video_quality')->nullable()->after('publish_date'); // 'HD', '4K', 'SD'
            $table->text('download_url')->nullable()->after('video_quality');
            
            // Additional metadata
            $table->string('imdb_id')->nullable()->after('download_url');
            $table->string('tmdb_id')->nullable()->after('imdb_id');
            $table->integer('view_count')->default(0)->after('tmdb_id');
            
            // Runtime per episode for series
            $table->string('runtime')->nullable()->after('view_count'); // e.g. "45min"
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->dropColumn([
                'trailer_url',
                'trailer_type',
                'is_series',
                'season_count',
                'episode_count',
                'publish_date',
                'video_quality',
                'download_url',
                'imdb_id',
                'tmdb_id',
                'view_count',
                'runtime'
            ]);
        });
    }
};
