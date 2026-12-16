<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    // Údaje, které lze uložit z ověřeného formuláře.
    protected $fillable = ['title', 'location', 'starts_at', 'capacity', 'published'];

    protected $attributes = ['published' => false];

    // Laravel převede datum na objekt Carbon a stav na boolean.
    protected $casts = [
        'starts_at' => 'datetime',
        'capacity' => 'integer',
        'published' => 'boolean',
    ];

    // Vztah 1:N mezi akcí a registracemi.
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    // Opakovaně použitelný filtr: jen publikované budoucí akce.
    public function scopePublicUpcoming(Builder $query): Builder
    {
        return $query->where('published', true)->where('starts_at', '>', now());
    }

    public function isPublicUpcoming(): bool
    {
        return $this->published && $this->starts_at->isFuture();
    }

    // Vypočítáme počet zbývajících míst. Prefetch přes withCount šetří dotazy.
    public function remainingCapacity(): int
    {
        $count = $this->registrations_count ?? $this->registrations()->count();

        return max(0, $this->capacity - $count);
    }
}
