<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ForumTopic extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'informatika' => 'Informatika',
        'kka' => 'KKA & AI',
        'lab_jaringan' => 'Lab & Jaringan',
        'kurikulum' => 'Kurikulum & Asesmen',
        'umum' => 'Diskusi Umum',
    ];

    protected $fillable = [
        'user_id',
        'category',
        'title',
        'slug',
        'body',
        'is_pinned',
        'is_solved',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'is_solved' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(ForumReply::class);
    }
}
