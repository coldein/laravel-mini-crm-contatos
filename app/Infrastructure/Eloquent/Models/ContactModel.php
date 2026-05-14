<?php

declare(strict_types=1);

namespace App\Infrastructure\Eloquent\Models;

use Database\Factories\ContactModelFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Persistence model for contacts. Mapping to the domain entity lives in the repository.
 */
final class ContactModel extends Model
{
    /** @use HasFactory<ContactModelFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $table = 'contacts';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'score',
        'status',
        'processed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'processed_at' => 'immutable_datetime',
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
            'deleted_at' => 'immutable_datetime',
        ];
    }

    protected static function newFactory(): ContactModelFactory
    {
        return ContactModelFactory::new();
    }
}
