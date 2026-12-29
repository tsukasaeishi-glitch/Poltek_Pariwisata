<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_package_id')
                ->nullable()
                ->constrained('tour_packages')
                ->nullOnDelete();
            $table->string('title');
            $table->string('caption', 500)->nullable();
            $table->string('image_path');
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();

            $table->index(['tour_package_id', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_galleries');
    }
};
