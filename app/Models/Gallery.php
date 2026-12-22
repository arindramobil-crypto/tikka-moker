<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gallery extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'workshop' => 'Workshop',
        'rapat' => 'Rapat Koordinasi',
        'pelatihan' => 'Pelatihan',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'user_id',
        'title',
        'category',
        'description',
        'image_path',
        'event_date',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
