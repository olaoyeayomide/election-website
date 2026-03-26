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
        Schema::create('votes', function (Blueprint $table) {
            $table->id();

            $table ->foreignId('student_id')->constrained()->onDelete('cascade');
            $table ->foreignId('candidate_id')->constrained()->onDelete('cascade');

            $table->string('position');
            $table->string('campus'); 
            $table->timestamps();

            $table->unique(['student_id', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
