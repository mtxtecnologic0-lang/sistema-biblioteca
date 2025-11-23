<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Libro;
use App\Models\Usuario;
use App\Models\Prestamo;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class EstadisticaController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $estadisticas = [
                'totales' => $this->obtenerTotales(),
                'prestamos' => $this->obtenerEstadisticasPrestamos(),
                'libros_populares' => $this->obtenerLibrosPopulares(),
                'usuarios_activos' => $this->obtenerUsuariosActivos(),
                'generos' => $this->obtenerEstadisticasGeneros(),
            ];

            return response()->json([
                'success' => true,
                'data' => $estadisticas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    private function obtenerTotales(): array
    {
        return [
            'total_libros' => Libro::count(),
            'total_usuarios' => Usuario::count(),
            'total_prestamos' => Prestamo::count(),
            'libros_disponibles' => Libro::where('disponible', true)->count(),
            'prestamos_activos' => Prestamo::where('estado', 'activo')->count(),
            'prestamos_atrasados' => Prestamo::where('estado', 'atrasado')->count(),
        ];
    }

    private function obtenerEstadisticasPrestamos(): array
    {
        $prestamosHoy = Prestamo::whereDate('fecha_prestamo', today())->count();
        $devolucionesHoy = Prestamo::whereDate('fecha_devolucion_real', today())->count();
        
        $prestamosSemana = Prestamo::whereBetween('fecha_prestamo', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ])->count();

        $prestamosMes = Prestamo::whereMonth('fecha_prestamo', now()->month)
            ->whereYear('fecha_prestamo', now()->year)
            ->count();

        return [
            'prestamos_hoy' => $prestamosHoy,
            'devoluciones_hoy' => $devolucionesHoy,
            'prestamos_semana' => $prestamosSemana,
            'prestamos_mes' => $prestamosMes,
        ];
    }

    private function obtenerLibrosPopulares(int $limit = 10): array
    {
        return Libro::select('libros.*', DB::raw('COUNT(prestamos.id) as total_prestamos'))
            ->leftJoin('prestamos', 'libros.id', '=', 'prestamos.libro_id')
            ->groupBy('libros.id')
            ->orderByDesc('total_prestamos')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    private function obtenerUsuariosActivos(int $limit = 10): array
    {
        return Usuario::select('usuarios.*', DB::raw('COUNT(prestamos.id) as total_prestamos'))
            ->leftJoin('prestamos', 'usuarios.id', '=', 'prestamos.usuario_id')
            ->groupBy('usuarios.id')
            ->orderByDesc('total_prestamos')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    private function obtenerEstadisticasGeneros(): array
    {
        $generos = Libro::select('genero', DB::raw('COUNT(*) as total'))
            ->groupBy('genero')
            ->orderByDesc('total')
            ->get()
            ->toArray();

        $generosPrestados = DB::table('libros')
            ->select('libros.genero', DB::raw('COUNT(prestamos.id) as total_prestamos'))
            ->leftJoin('prestamos', 'libros.id', '=', 'prestamos.libro_id')
            ->groupBy('libros.genero')
            ->orderByDesc('total_prestamos')
            ->get()
            ->toArray();

        return [
            'libros_por_genero' => $generos,
            'prestamos_por_genero' => $generosPrestados,
        ];
    }

    public function tendencias(): JsonResponse
    {
        try {
            $prestamos = DB::table('prestamos')
                ->select(
                    DB::raw('YEAR(fecha_prestamo) as año'),
                    DB::raw('MONTH(fecha_prestamo) as mes'),
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy('año', 'mes')
                ->orderBy('año', 'desc')
                ->orderBy('mes', 'desc')
                ->limit(12)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $prestamos
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}