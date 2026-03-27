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
        Schema::create('elections', function (Blueprint $table) {
            $table->id();
            $table->string('title'); //"2026 Student Union Election"
            $table->text('description')->nullable();
            $table->string('campus');

            $table->dateTime('start_time'); //When the voting starts
            $table->dateTime('end_time'); // When the voting ends

            $table->boolean('is_open')->default(false);
            
            // Can only be one of these values
            $table->enum('status', ['pending', 'ongoing', 'ended'])->default('pending');
            
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('elections');
    }
};
