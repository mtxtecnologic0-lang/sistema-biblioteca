<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\UsuarioService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UsuarioController extends Controller
{
    protected $usuarioService;

    public function __construct(UsuarioService $usuarioService)
    {
        $this->usuarioService = $usuarioService;
    }

    public function index(Request $request): JsonResponse
    {
        try {
            if ($request->has('search')) {
                $usuarios = $this->usuarioService->buscar($request->search);
            } elseif ($request->has('activos')) {
                $usuarios = $this->usuarioService->obtenerActivos();
            } elseif ($request->has('paginate')) {
                $usuarios = $this->usuarioService->obtenerConPaginacion($request->get('per_page', 15));
            } else {
                $usuarios = $this->usuarioService->obtenerTodos();
            }

            return response()->json([
                'success' => true,
                'data' => $usuarios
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
                'nombre' => 'required|string|max:255',
                'email' => 'required|email|unique:usuarios,email',
                'telefono' => 'nullable|string|max:20',
                'direccion' => 'nullable|string',
                'tipo' => 'required|in:estudiante,profesor,general',
                'max_prestamos' => 'nullable|integer|min:1',
            ]);

            $usuario = $this->usuarioService->crear($validated);

            return response()->json([
                'success' => true,
                'message' => 'Usuario creado exitosamente',
                'data' => $usuario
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
            $usuario = $this->usuarioService->obtenerPorId($id);

            return response()->json([
                'success' => true,
                'data' => $usuario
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
                'nombre' => 'sometimes|string|max:255',
                'email' => 'sometimes|email|unique:usuarios,email,' . $id,
                'telefono' => 'nullable|string|max:20',
                'direccion' => 'nullable|string',
                'tipo' => 'sometimes|in:estudiante,profesor,general',
                'activo' => 'sometimes|boolean',
                'max_prestamos' => 'nullable|integer|min:1',
            ]);

            $usuario = $this->usuarioService->actualizar($id, $validated);

            return response()->json([
                'success' => true,
                'message' => 'Usuario actualizado exitosamente',
                'data' => $usuario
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
            $this->usuarioService->eliminar($id);

            return response()->json([
                'success' => true,
                'message' => 'Usuario eliminado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}