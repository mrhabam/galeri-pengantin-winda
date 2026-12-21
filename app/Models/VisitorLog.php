<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'visitor_name',
        'origin_city',
        'visit_date',
        'visitor_count',
        'purpose',
        'notes',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'visitor_count' => 'integer',
    ];

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('visitor_name', 'like', "%{$term}%")
                ->orWhere('origin_city', 'like', "%{$term}%")
                ->orWhere('purpose', 'like', "%{$term}%");
        });
    }
}