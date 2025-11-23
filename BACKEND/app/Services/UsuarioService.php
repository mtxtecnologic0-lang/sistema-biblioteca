<?php

namespace App\Services;

use App\Repositories\UsuarioRepository;
use Illuminate\Database\Eloquent\Collection;

class UsuarioService
{
    protected $usuarioRepository;

    public function __construct(UsuarioRepository $usuarioRepository)
    {
        $this->usuarioRepository = $usuarioRepository;
    }

    public function obtenerTodos(): Collection
    {
        return $this->usuarioRepository->all();
    }

    public function obtenerConPaginacion(int $perPage = 15)
    {
        return $this->usuarioRepository->paginate($perPage);
    }

    public function obtenerPorId(int $id)
    {
        $usuario = $this->usuarioRepository->find($id);
        
        if (!$usuario) {
            throw new \Exception('Usuario no encontrado');
        }
        
        return $usuario;
    }

    public function crear(array $data)
    {
        $existente = $this->usuarioRepository->findByEmail($data['email']);
        
        if ($existente) {
            throw new \Exception('Ya existe un usuario con ese email');
        }

        if (!isset($data['max_prestamos'])) {
            $data['max_prestamos'] = match($data['tipo'] ?? 'general') {
                'estudiante' => 3,
                'profesor' => 5,
                'general' => 2,
                default => 3,
            };
        }

        return $this->usuarioRepository->create($data);
    }

    public function actualizar(int $id, array $data)
    {
        $usuario = $this->obtenerPorId($id);

        if (isset($data['email']) && $data['email'] !== $usuario->email) {
            $existente = $this->usuarioRepository->findByEmail($data['email']);
            
            if ($existente) {
                throw new \Exception('Ya existe un usuario con ese email');
            }
        }

        $this->usuarioRepository->update($id, $data);
        
        return $this->obtenerPorId($id);
    }

    public function eliminar(int $id)
    {
        $usuario = $this->obtenerPorId($id);

        if ($usuario->prestamosActivos()->exists()) {
            throw new \Exception('No se puede eliminar un usuario con préstamos activos');
        }

        return $this->usuarioRepository->delete($id);
    }

    public function buscar(string $term): Collection
    {
        return $this->usuarioRepository->search($term);
    }

    public function obtenerActivos(): Collection
    {
        return $this->usuarioRepository->activos();
    }
}