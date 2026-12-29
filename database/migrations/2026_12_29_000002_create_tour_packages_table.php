<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_packages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 30);
            $table->string('destination');
            $table->string('duration', 50)->index();
            $table->decimal('price', 12, 2)->index();
            $table->unsignedInteger('quota')->index();
            $table->text('summary');
            $table->longText('description');
            $table->json('itinerary');
            $table->json('facilities_included');
            $table->string('cover_image')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_published')->default(false)->index();
            $table->timestamps();

            $table->index(['category', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_packages');
    }
};
