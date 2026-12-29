
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trails', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                  ->constrained()
                  ->restrictOnDelete();

            $table->string('name');
            $table->string('slug')->unique();
            $table->string('location');
            $table->text('description');

            $table->enum('difficulty', [
                'Easy',
                'Moderate',
                'Hard',
                'Expert'
            ])->default('Moderate');

            $table->decimal('duration_hours', 5, 2)->nullable();
            $table->decimal('distance_km', 6, 2)->nullable();
            $table->unsignedInteger('elevation_m')->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->string('best_season')->nullable();
            $table->string('image_path')->nullable();

            $table->enum('status', [
                'draft',
                'published'
            ])->default('draft');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trails');
    }
};
