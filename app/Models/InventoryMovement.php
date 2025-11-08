<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $product_id
 * @property int $user_id
 * @property int|null $supplier_id
 * @property string $type
 * @property int $quantity
 * @property float|null $unit_cost
 * @property string $reason
 * @property string|null $reference
 * @property \Illuminate\Support\Carbon $movement_date
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property int $created_by
 */
class InventoryMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'supplier_id',
        'type',
        'quantity',
        'unit_cost',
        'reason',
        'reference',
        'movement_date',
        'created_by', // <-- agregado
    ];

    protected $casts = [
        'unit_cost' => 'decimal:2',
        'movement_date' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Scope para movimientos de entrada
     */
    public function scopeEntries($query)
    {
        return $query->where('type', 'entrada');
    }

    /**
     * Scope para movimientos de salida
     */
    public function scopeOutputs($query)
    {
        return $query->where('type', 'salida');
    }

    /**
     * Calcular el costo total del movimiento
     */
    public function getTotalCostAttribute()
    {
        return $this->unit_cost ? $this->quantity * $this->unit_cost : 0;
    }
}
