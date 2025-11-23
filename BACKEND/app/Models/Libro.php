<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Libro extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'titulo',
        'autor',
        'genero',
        'descripcion',
        'isbn',
        'cantidad_total',
        'cantidad_disponible',
        'disponible'
    ];

    protected $casts = [
        'disponible' => 'boolean',
        'cantidad_total' => 'integer',
        'cantidad_disponible' => 'integer',
    ];

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }

    public function scopeDisponibles($query)
    {
        return $query->where('cantidad_disponible', '>', 0);
    }

    public function actualizarDisponibilidad()
    {
        $this->disponible = $this->cantidad_disponible > 0;
        $this->save();
    }
}