<?php

namespace App\Repositories;

use App\Models\Prestamo;
use Illuminate\Database\Eloquent\Collection;

class PrestamoRepository
{
    protected $model;

    public function __construct(Prestamo $prestamo)
    {
        $this->model = $prestamo;
    }

    public function all(): Collection
    {
        return $this->model
            ->with(['libro', 'usuario'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function paginate(int $perPage = 15)
    {
        return $this->model
            ->with(['libro', 'usuario'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function find(int $id): ?Prestamo
    {
        return $this->model->with(['libro', 'usuario'])->find($id);
    }

    public function create(array $data): Prestamo
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $prestamo = $this->find($id);
        if (!$prestamo) {
            return false;
        }
        return $prestamo->update($data);
    }

    public function delete(int $id): bool
    {
        $prestamo = $this->find($id);
        if (!$prestamo) {
            return false;
        }
        return $prestamo->delete();
    }

    public function activos(): Collection
    {
        return $this->model
            ->with(['libro', 'usuario'])
            ->activos()
            ->get();
    }

    public function atrasados(): Collection
    {
        return $this->model
            ->with(['libro', 'usuario'])
            ->atrasados()
            ->get();
    }

    public function porUsuario(int $usuarioId): Collection
    {
        return $this->model
            ->with(['libro'])
            ->where('usuario_id', $usuarioId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function porLibro(int $libroId): Collection
    {
        return $this->model
            ->with(['usuario'])
            ->where('libro_id', $libroId)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}