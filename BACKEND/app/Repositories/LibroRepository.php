<?php

namespace App\Repositories;

use App\Models\Libro;
use Illuminate\Database\Eloquent\Collection;

class LibroRepository
{
    protected $model;

    public function __construct(Libro $libro)
    {
        $this->model = $libro;
    }

    public function all(): Collection
    {
        return $this->model->orderBy('titulo')->get();
    }

    public function paginate(int $perPage = 15)
    {
        return $this->model->orderBy('titulo')->paginate($perPage);
    }

    public function find(int $id): ?Libro
    {
        return $this->model->find($id);
    }

    public function create(array $data): Libro
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $libro = $this->find($id);
        if (!$libro) {
            return false;
        }
        return $libro->update($data);
    }

    public function delete(int $id): bool
    {
        $libro = $this->find($id);
        if (!$libro) {
            return false;
        }
        return $libro->delete();
    }

    public function disponibles(): Collection
    {
        return $this->model->disponibles()->get();
    }

    public function search(string $term)
    {
        return $this->model
            ->where('titulo', 'like', "%{$term}%")
            ->orWhere('autor', 'like', "%{$term}%")
            ->orWhere('genero', 'like', "%{$term}%")
            ->get();
    }

    public function porGenero(string $genero): Collection
    {
        return $this->model->where('genero', $genero)->get();
    }
}