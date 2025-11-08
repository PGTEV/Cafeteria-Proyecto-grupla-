<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property int $capacity
 * @property string|null $location
 * @property string|null $description
 * @property bool $available
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Table extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'capacity',
        'location',
        'description',
        'available',
    ];

    protected $casts = [
        'available' => 'boolean',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Verificar si la mesa está disponible en una fecha y hora específica
     */
    public function isAvailable($date, $time)
    {
        return !$this->reservations()
            ->where('reservation_date', $date)
            ->where('reservation_time', $time)
            ->whereIn('status', ['confirmed', 'pending'])
            ->exists();
    }

    /**
     * Obtener mesas disponibles para una fecha y hora
     */
    public static function getAvailableTables($date, $time, $guestCount = null)
    {
        $query = static::where('available', true);

        if ($guestCount) {
            $query->where('capacity', '>=', $guestCount);
        }

        return $query->get()->filter(function ($table) use ($date, $time) {
            return $table->isAvailable($date, $time);
        });
    }
}