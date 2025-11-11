<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A migration class contains two methods: up and down. 
 * The up method is used to add new tables, columns, or indexes to your database, 
 * while the down method should reverse the operations performed by the up method.
 * https://laravel.com/docs/11.x/migrations#migration-structure
 */

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('workouts', function (Blueprint $table) {
            $table->id();                        // ID auto-incrementable
            $table->string('title',100);             // Exercise name (VARCHAR 255)
            $table->enum('type', ['cardio', 'strength', 'flexibility', 'balance']); // cardio, strength, flexibility, balance
            $table->unsignedInteger('duration');         // Duration in minutes. Unsigned for positive values only
            $table->unsignedInteger('calories')->nullable();  // Calories burned (puede ser NULL and unsigned for positive values only)
            $table->enum('difficulty', ['beginner', 'intermediate', 'advanced']);        // beginner, intermediate, advanced
            $table->date('date');                // Date of workout
            $table->text('notes')->nullable();   // Notes (puede ser NULL, long text)
            $table->timestamps();                // created_at y updated_at
        });

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workouts');
    }
};
