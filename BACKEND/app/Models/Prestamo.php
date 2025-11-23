<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Prestamo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'libro_id',
        'usuario_id',
        'fecha_prestamo',
        'fecha_devolucion_estimada',
        'fecha_devolucion_real',
        'estado',
        'observaciones'
    ];

    protected $casts = [
        'fecha_prestamo' => 'date',
        'fecha_devolucion_estimada' => 'date',
        'fecha_devolucion_real' => 'date',
    ];

    public function libro()
    {
        return $this->belongsTo(Libro::class);
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    public function estaAtrasado()
    {
        if ($this->estado !== 'activo') {
            return false;
        }
        
        return Carbon::now()->greaterThan($this->fecha_devolucion_estimada);
    }

    public function verificarEstado()
    {
        if ($this->estaAtrasado()) {
            $this->estado = 'atrasado';
            $this->save();
        }
    }

    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }

    public function scopeAtrasados($query)
    {
        return $query->where('estado', 'atrasado');
    }
}