<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $reservation_number
 * @property int|null $user_id
 * @property int $table_id
 * @property string $customer_name
 * @property string $customer_phone
 * @property string|null $customer_email
 * @property int $guest_count
 * @property string $reservation_date
 * @property string $reservation_time
 * @property string $status
 * @property string|null $special_requests
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_number',
        'user_id',
        'table_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'guest_count',
        'reservation_date',
        'reservation_time',
        'status',
        'special_requests',
    ];

    protected $casts = [
        'reservation_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    /**
     * Generar número de reserva automáticamente
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($reservation) {
            $reservation->reservation_number = 'RES-' . str_pad(static::count() + 1, 6, '0', STR_PAD_LEFT);
        });
    }

    /**
     * Scope para reservas confirmadas
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope para reservas pendientes
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope para reservas de hoy
     */
    public function scopeToday($query)
    {
        return $query->where('reservation_date', today());
    }

    /**
     * Scope para reservas por fecha
     */
    public function scopeForDate($query, $date)
    {
        return $query->where('reservation_date', $date);
    }

    /**
     * Verificar si la reserva es para hoy
     */
    public function getIsTodayAttribute(): bool
    {
        return \Illuminate\Support\Carbon::parse($this->reservation_date)->isToday();
    }

    /**
     * Obtener la fecha y hora completa de la reserva
     */
    public function getFullDateTimeAttribute(): string
    {
        return \Illuminate\Support\Carbon::parse($this->reservation_date)->format('d/m/Y') . ' ' . $this->reservation_time;
    }
}