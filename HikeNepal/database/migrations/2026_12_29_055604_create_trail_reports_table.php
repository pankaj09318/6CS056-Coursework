<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trail_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('trail_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('title');
            $table->text('description');

            $table->enum('condition', [
                'Good',
                'Moderate',
                'Poor',
                'Closed'
            ]);

            $table->string('image_path')->nullable();

            $table->enum('status', [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trail_reports');
    }
};