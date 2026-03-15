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
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            // NOTE: IN this place it is explaining that each candidate is linked to a student record maning every candidate MUST be a student first

            $table->foreinId('position_id')->after('election_id')->constrained()->onDelete('cascade');
            // Each candidate is contesting for a specific position in an election
            $table->text('manifesto')->nullable();
            $table->string('photo')->nullable();
            $table->string('level');
            $table->string('department');
            $table->string('faculty');
            $table->string('campus');
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            
            // This prevent a student from contesting for the same position twice
            $table->unique(['student_id', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
