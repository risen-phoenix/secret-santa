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
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('giver_id')->constrained('people');
            $table->foreignId('receiver_id')->constrained('people');
            $table->year('assignment_year');
            $table->timestamp('assigned_at');
            $table->timestamps();
            
            $table->unique(['giver_id', 'assignment_year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
