<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->foreignId('position_id')
                  ->constrained()
                  ->onDelete('cascade');

            // $table->foreignId('election_id')
            //       ->constrained()
            //       ->onDelete('cascade');

            $table->text('manifesto')->nullable();
            $table->string('photo')->nullable();
            $table->string('level');
            $table->string('department');
            $table->string('faculty');
            $table->string('campus');
            $table->boolean('is_active')->default(true);

            // Ensure a student can’t contest the same position in the same election twice
            $table->unique(['student_id', 'position_id']);

            // $table->unique(['student_id', 'position_id', 'election_id ']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
