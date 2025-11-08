<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property float $price
 * @property int $stock
 * @property int $min_stock
 * @property string $unit
 * @property string $category
 * @property bool $available
 * @property bool $featured
 * @property string|null $image
 * @property string|null $ingredients
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereCategory($value)
 */
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'ingredients',
        'price',
        'stock',
        'min_stock',
        'unit',
        'category',
        'available',
        'featured',
        'image',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'available' => 'boolean',
        'featured' => 'boolean',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Verificar si el producto tiene stock bajo
     */
    public function getIsLowStockAttribute(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    /**
     * Scope para productos disponibles
     */
    public function scopeAvailable($query)
    {
        return $query->where('available', true);
    }

    /**
     * Scope para productos destacados
     */
    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    /**
     * Scope para productos por categoría
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function inventoryMovements()
    {
    return $this->hasMany(InventoryMovement::class);
}

public function suppliers()
{
    return $this->belongsToMany(Supplier::class, 'product_supplier');
}

/**
 * Actualizar stock basado en movimientos
 */
public function updateStock()
{
    $totalEntries = $this->inventoryMovements()->entries()->sum('quantity');
    $totalOutputs = $this->inventoryMovements()->outputs()->sum('quantity');
    
    $this->stock = $totalEntries - $totalOutputs;
    $this->save();
}


}