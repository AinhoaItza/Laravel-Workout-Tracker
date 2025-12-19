<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Workout extends Model
{
    use HasFactory;
    
    /**
     * Attributes that are mass assignable
     * @see https://laravel.com/docs/11.x/eloquent#mass-assignment
     */
    protected $fillable = [
        'user_id',
        'title',
        'type',
        'duration',
        'calories',
        'difficulty',
        'date',
        'notes'
    ];
    
    /**
     * The attributes that should be cast to native types
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'duration' => 'integer',
            'calories' => 'integer'
        ];
    }

    /**
     * ===
     * RELATIONSHIPS
     * ====
     */

    /**
     * Workout belongs to User (Many-to-One)
     * @see https://laravel.com/docs/11.x/eloquent-relationships
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Workout has many Exercises (One-to-Many)
     */
    public function exercises(): HasMany
    {
        return $this->hasMany(Exercise::class);
    }

    /**
     * ======
     * QUERY SCOPES - FAT MODELS, SKINNY CONTROLLERS
     * ======
     * 
     * Encapsulates filtering logic that was previously in the controller.
     * Makes queries reusable, testable, and chainable.
     * 
     * @see https://laravel.com/docs/11.x/eloquent#query-scopes
     */

    /**
     * Filter workouts by difficulty level
     * 
     * Usage: Workout::difficulty('beginner')->get()
     */
    public function scopeDifficulty(Builder $query, string $difficulty): Builder
    {
        return $query->where('difficulty', $difficulty);
    }

    /**
     * Search workouts across multiple fields including related exercises
     * 
     * Uses whereHas to query relationship existence - searches in related exercises.
     * @see https://laravel.com/docs/11.x/eloquent-relationships#querying-relationship-existence
     * 
     * Usage: Workout::search('running')->get()
     */
    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function (Builder $q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('type', 'LIKE', "%{$search}%")
              ->orWhere('difficulty', 'LIKE', "%{$search}%")
              ->orWhereHas('exercises', function (Builder $exerciseQuery) use ($search) {
                  $exerciseQuery->where('name', 'LIKE', "%{$search}%");
              });
        });
    }

    /**
     * Filter workouts by user (row-level security)
     * 
     * Usage: Workout::forUser(auth()->id())->get()
     */
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }


    /**
     * Get formatted duration (e.g., "1h 30min")
     */
    public function getFormattedDuration(): string
    {
        $hours = floor($this->duration / 60);
        $minutes = $this->duration % 60;

        if ($hours > 0) {
            return $hours . 'h ' . $minutes . 'min';
        }
        return $minutes . 'min';
    }

    /**
     * Get CSS class for difficulty badge
     */
    public function getDifficultyBadge(): string
    {
        return match ($this->difficulty) {
            'beginner' => 'badge-green',
            'intermediate' => 'badge-yellow',
            'advanced' => 'badge-red',
            default => 'badge-gray'
        };
    }

    /**
     * Get formatted date (e.g., "27 Oct 2025")
     */
    public function getFormattedDate(): string
    {
        return $this->date->format('d M Y');
    }
}