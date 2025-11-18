<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workout extends Model
{
    use HasFactory;
    
    /*attributes that are mass assignable - Laravel documentacion : https://laravel.com/docs/11.x/eloquent#mass-assignment */
    /*Required para Workout::create() & $workout->update() */
    protected $fillable = [
        'title',
        'type',
        'duration',
        'calories',
        'difficulty',
        'date',
        'notes'
    ];
    
    /*the attributes that should be cast.*/
    /*auto converts databse values to specific php types*/
    protected $casts = [
        'date' => 'date',
        'duration' => 'integer',
        'calories' => 'integer'
    ];

    /**Converts duration from minutes to a formatted string (e.g., "1h 30min")*/
    public function getFormattedDuration()
    {
        $hours = floor($this->duration / 60);
        $minutes = $this->duration % 60;

        if ($hours > 0) {
            return $hours . 'h ' . $minutes . 'min';
        }
        return $minutes . 'min';
    }

    /**Returns a CSS class based on the workout difficulty*/
    public function getDifficultyBadge()
    {
        return match ($this->difficulty) {
            'beginner' => 'badge-green',
            'intermediate' => 'badge-yellow',
            'advanced' => 'badge-red',
            default => 'badge-gray'
        };
    }

    /**Get formatted date (e.g., "27 Oct 2025")*/
    public function getFormattedDate()
    {
        return $this->date->format('d M Y');
    }
}
