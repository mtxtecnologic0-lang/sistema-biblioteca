<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PrestamoService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PrestamoController extends Controller
{
    protected $prestamoService;

    public function __construct(PrestamoService $prestamoService)
    {
        $this->prestamoService = $prestamoService;
    }

    public function index(Request $request): JsonResponse
    {
        try {
            if ($request->has('activos')) {
                $prestamos = $this->prestamoService->obtenerActivos();
            } elseif ($request->has('atrasados')) {
                $prestamos = $this->prestamoService->obtenerAtrasados();
            } elseif ($request->has('usuario_id')) {
                $prestamos = $this->prestamoService->obtenerPorUsuario($request->usuario_id);
            } elseif ($request->has('paginate')) {
                $prestamos = $this->prestamoService->obtenerConPaginacion($request->get('per_page', 15));
            } else {
                $prestamos = $this->prestamoService->obtenerTodos();
            }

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

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'libro_id' => 'required|exists:libros,id',
                'usuario_id' => 'required|exists:usuarios,id',
                'fecha_prestamo' => 'nullable|date',
                'fecha_devolucion_estimada' => 'nullable|date|after:fecha_prestamo',
                'observaciones' => 'nullable|string',
            ]);

            $prestamo = $this->prestamoService->crear($validated);

            return response()->json([
                'success' => true,
                'message' => 'Préstamo creado exitosamente',
                'data' => $prestamo
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $prestamo = $this->prestamoService->obtenerPorId($id);

            return response()->json([
                'success' => true,
                'data' => $prestamo
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'fecha_devolucion_estimada' => 'nullable|date',
                'observaciones' => 'nullable|string',
            ]);

            $prestamo = $this->prestamoService->actualizar($id, $validated);

            return response()->json([
                'success' => true,
                'message' => 'Préstamo actualizado exitosamente',
                'data' => $prestamo
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->prestamoService->eliminar($id);

            return response()->json([
                'success' => true,
                'message' => 'Préstamo eliminado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function devolver(Request $request, int $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'fecha_devolucion_real' => 'nullable|date',
                'observaciones' => 'nullable|string',
            ]);

            $prestamo = $this->prestamoService->registrarDevolucion($id, $validated);

            return response()->json([
                'success' => true,
                'message' => 'Devolución registrada exitosamente',
                'data' => $prestamo
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}