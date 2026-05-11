<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $author
 * @property string $genre
 * @property string $isbn
 * @property string|null $description
 */
class Book extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'author',
        'genre',
        'isbn',
        'description',
    ];

    /**
     * @return BelongsTo<User, Book>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
