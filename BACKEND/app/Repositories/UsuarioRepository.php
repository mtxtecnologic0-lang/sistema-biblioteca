<?php

namespace App\Repositories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Collection;

class UsuarioRepository
{
    protected $model;

    public function __construct(Usuario $usuario)
    {
        $this->model = $usuario;
    }

    public function all(): Collection
    {
        return $this->model->orderBy('nombre')->get();
    }

    public function paginate(int $perPage = 15)
    {
        return $this->model->orderBy('nombre')->paginate($perPage);
    }

    public function find(int $id): ?Usuario
    {
        return $this->model->find($id);
    }

    public function create(array $data): Usuario
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $usuario = $this->find($id);
        if (!$usuario) {
            return false;
        }
        return $usuario->update($data);
    }

    public function delete(int $id): bool
    {
        $usuario = $this->find($id);
        if (!$usuario) {
            return false;
        }
        return $usuario->delete();
    }

    public function findByEmail(string $email): ?Usuario
    {
        return $this->model->where('email', $email)->first();
    }

    public function activos(): Collection
    {
        return $this->model->where('activo', true)->get();
    }

    public function search(string $term): Collection
    {
        return $this->model
            ->where('nombre', 'like', "%{$term}%")
            ->orWhere('email', 'like', "%{$term}%")
            ->get();
    }
}