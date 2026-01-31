<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'sku',
        'nombre',
        'categoria',
        'precio',
        'stock',
        'proveedor',
        'moneda',
        'activo',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'activo' => 'boolean',
        'precio' => 'decimal:2',
    ];

    // Relación: un producto pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
