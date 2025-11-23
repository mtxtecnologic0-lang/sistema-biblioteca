<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Usuario extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'direccion',
        'tipo',
        'activo',
        'libros_prestados',
        'max_prestamos'
    ];

    protected $casts = [
        'activo' => 'boolean',
        'libros_prestados' => 'integer',
        'max_prestamos' => 'integer',
    ];

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }

    public function prestamosActivos()
    {
        return $this->hasMany(Prestamo::class)->where('estado', 'activo');
    }

    public function puedePrestar()
    {
        return $this->activo && $this->libros_prestados < $this->max_prestamos;
    }

    public function incrementarPrestamos()
    {
        $this->increment('libros_prestados');
    }

    public function decrementarPrestamos()
    {
        if ($this->libros_prestados > 0) {
            $this->decrement('libros_prestados');
        }
    }
}