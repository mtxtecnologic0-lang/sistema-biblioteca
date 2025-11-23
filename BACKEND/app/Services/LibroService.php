<?php

namespace App\Services;

use App\Repositories\LibroRepository;
use Illuminate\Database\Eloquent\Collection;

class LibroService
{
    protected $libroRepository;

    public function __construct(LibroRepository $libroRepository)
    {
        $this->libroRepository = $libroRepository;
    }

    public function obtenerTodos(): Collection
    {
        return $this->libroRepository->all();
    }

    public function obtenerConPaginacion(int $perPage = 15)
    {
        return $this->libroRepository->paginate($perPage);
    }

    public function obtenerPorId(int $id)
    {
        $libro = $this->libroRepository->find($id);
        
        if (!$libro) {
            throw new \Exception('Libro no encontrado');
        }
        
        return $libro;
    }

    public function crear(array $data)
    {
        if (isset($data['cantidad_disponible']) && isset($data['cantidad_total'])) {
            if ($data['cantidad_disponible'] > $data['cantidad_total']) {
                throw new \Exception('La cantidad disponible no puede ser mayor a la cantidad total');
            }
        }

        $data['disponible'] = ($data['cantidad_disponible'] ?? 1) > 0;

        return $this->libroRepository->create($data);
    }

    public function actualizar(int $id, array $data)
    {
        $libro = $this->obtenerPorId($id);

        if (isset($data['cantidad_disponible']) && isset($data['cantidad_total'])) {
            if ($data['cantidad_disponible'] > $data['cantidad_total']) {
                throw new \Exception('La cantidad disponible no puede ser mayor a la cantidad total');
            }
        }

        if (isset($data['cantidad_disponible'])) {
            $data['disponible'] = $data['cantidad_disponible'] > 0;
        }

        $this->libroRepository->update($id, $data);
        
        return $this->obtenerPorId($id);
    }

    public function eliminar(int $id)
    {
        $libro = $this->obtenerPorId($id);

        if ($libro->prestamos()->where('estado', 'activo')->exists()) {
            throw new \Exception('No se puede eliminar un libro con préstamos activos');
        }

        return $this->libroRepository->delete($id);
    }

    public function buscar(string $term): Collection
    {
        return $this->libroRepository->search($term);
    }

    public function obtenerDisponibles(): Collection
    {
        return $this->libroRepository->disponibles();
    }
}