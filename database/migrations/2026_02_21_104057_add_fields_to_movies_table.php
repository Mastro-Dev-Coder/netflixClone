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
            $table->enum('status', ['publish', 'draft', 'pending'])->default('publish')->after('is_featured');
            $table->integer('rating')->default(0)->after('status');
            $table->string('tags')->nullable()->after('rating');
            $table->string('director')->nullable()->after('tags');
            $table->text('cast')->nullable()->after('director');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->dropColumn(['status', 'rating', 'tags', 'director', 'cast']);
        });
    }
};
