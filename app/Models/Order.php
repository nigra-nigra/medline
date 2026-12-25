<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $status_id
 * @property string $specialization
 * @property string $doctor
 * @property string $appointment_date
 * @property string $appointment_time
 * @property string $reason
 * @property string $payment
 */
class Order extends Model
{
    protected $fillable = [
        'user_id',
        'status_id',
        'specialization',
        'doctor',
        'appointment_date',
        'appointment_time',
        'reason',
        'payment',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
        ];
    }

    /**
     * Get the patient who created the order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the order status.
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    /**
     * Get the appointment datetime label.
     */
    public function appointmentLabel(): string
    {
        return $this->appointment_date->format('d.m.Y').' '.mb_substr($this->appointment_time, 0, 5);
    }
}
