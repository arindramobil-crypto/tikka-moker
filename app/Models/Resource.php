<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resource extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'category',
        'title',
        'description',
        'gdrive_url',
        'status',
    ];

    /**
     * Get the user who submitted the resource.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
