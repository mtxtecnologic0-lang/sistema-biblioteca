<?php

namespace App\Services;

use App\Repositories\PrestamoRepository;
use App\Repositories\LibroRepository;
use App\Repositories\UsuarioRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class PrestamoService
{
    protected $prestamoRepository;
    protected $libroRepository;
    protected $usuarioRepository;

    public function __construct(
        PrestamoRepository $prestamoRepository,
        LibroRepository $libroRepository,
        UsuarioRepository $usuarioRepository
    ) {
        $this->prestamoRepository = $prestamoRepository;
        $this->libroRepository = $libroRepository;
        $this->usuarioRepository = $usuarioRepository;
    }

    public function obtenerTodos(): Collection
    {
        return $this->prestamoRepository->all();
    }

    public function obtenerConPaginacion(int $perPage = 15)
    {
        return $this->prestamoRepository->paginate($perPage);
    }

    public function obtenerPorId(int $id)
    {
        $prestamo = $this->prestamoRepository->find($id);
        
        if (!$prestamo) {
            throw new \Exception('Préstamo no encontrado');
        }
        
        return $prestamo;
    }

    public function crear(array $data)
    {
        $usuario = $this->usuarioRepository->find($data['usuario_id']);
        if (!$usuario) {
            throw new \Exception('Usuario no encontrado');
        }

        if (!$usuario->puedePrestar()) {
            throw new \Exception('El usuario ha alcanzado el límite de préstamos o está inactivo');
        }

        $libro = $this->libroRepository->find($data['libro_id']);
        if (!$libro) {
            throw new \Exception('Libro no encontrado');
        }

        if ($libro->cantidad_disponible <= 0) {
            throw new \Exception('No hay ejemplares disponibles de este libro');
        }

        if (!isset($data['fecha_prestamo'])) {
            $data['fecha_prestamo'] = Carbon::now()->format('Y-m-d');
        }

        if (!isset($data['fecha_devolucion_estimada'])) {
            $data['fecha_devolucion_estimada'] = Carbon::now()->addDays(15)->format('Y-m-d');
        }

        $data['estado'] = 'activo';

        $prestamo = $this->prestamoRepository->create($data);

        $libro->cantidad_disponible--;
        $libro->actualizarDisponibilidad();

        $usuario->incrementarPrestamos();

        return $prestamo;
    }

    public function registrarDevolucion(int $id, array $data = [])
    {
        $prestamo = $this->obtenerPorId($id);

        if ($prestamo->estado === 'devuelto') {
            throw new \Exception('Este préstamo ya fue devuelto');
        }

        $prestamo->fecha_devolucion_real = $data['fecha_devolucion_real'] ?? Carbon::now()->format('Y-m-d');
        $prestamo->estado = 'devuelto';
        if (isset($data['observaciones'])) {
            $prestamo->observaciones = $data['observaciones'];
        }
        $prestamo->save();

        $libro = $prestamo->libro;
        $libro->cantidad_disponible++;
        $libro->actualizarDisponibilidad();

        $usuario = $prestamo->usuario;
        $usuario->decrementarPrestamos();

        return $prestamo;
    }

    public function actualizar(int $id, array $data)
    {
        $this->prestamoRepository->update($id, $data);
        return $this->obtenerPorId($id);
    }

    public function eliminar(int $id)
    {
        $prestamo = $this->obtenerPorId($id);

        if ($prestamo->estado === 'activo') {
            throw new \Exception('No se puede eliminar un préstamo activo. Primero registre la devolución.');
        }

        return $this->prestamoRepository->delete($id);
    }

    public function obtenerActivos(): Collection
    {
        return $this->prestamoRepository->activos();
    }

    public function obtenerAtrasados(): Collection
    {
        return $this->prestamoRepository->atrasados();
    }

    public function obtenerPorUsuario(int $usuarioId): Collection
    {
        return $this->prestamoRepository->porUsuario($usuarioId);
    }
}