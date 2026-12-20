<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 */
class Status extends Model
{
    public const NEW = 'новая';

    public const CONFIRMED = 'подтверждена';

    public const COMPLETED = 'приём состоялся';

    public const CANCELLED = 'отменена';

    /**
     * @var list<string>
     */
    public const ALL = [
        self::NEW,
        self::CONFIRMED,
        self::COMPLETED,
        self::CANCELLED,
    ];

    protected $fillable = ['name'];

    /**
     * Get the orders with this status.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
