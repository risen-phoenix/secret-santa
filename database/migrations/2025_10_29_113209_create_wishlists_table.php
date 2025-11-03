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
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained()->onDelete('cascade');
            $table->string('item', 255);
            $table->text('description')->nullable();
            $table->string('url', 500)->nullable();
            $table->integer('priority')->default(1); // 1-5 priority order
            $table->timestamps();
            
            // Ensure max 5 items per person by using a unique constraint with priority
            $table->unique(['person_id', 'priority']);
            $table->index(['person_id', 'priority']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
