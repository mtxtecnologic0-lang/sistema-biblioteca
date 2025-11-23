<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\LibroService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LibroController extends Controller
{
    protected $libroService;

    public function __construct(LibroService $libroService)
    {
        $this->libroService = $libroService;
    }

    public function index(Request $request): JsonResponse
    {
        try {
            if ($request->has('search')) {
                $libros = $this->libroService->buscar($request->search);
            } elseif ($request->has('disponibles')) {
                $libros = $this->libroService->obtenerDisponibles();
            } elseif ($request->has('paginate')) {
                $libros = $this->libroService->obtenerConPaginacion($request->get('per_page', 15));
            } else {
                $libros = $this->libroService->obtenerTodos();
            }

            return response()->json([
                'success' => true,
                'data' => $libros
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
                'titulo' => 'required|string|max:255',
                'autor' => 'required|string|max:255',
                'genero' => 'required|string|max:255',
                'descripcion' => 'nullable|string',
                'isbn' => 'nullable|string|unique:libros,isbn',
                'cantidad_total' => 'required|integer|min:1',
                'cantidad_disponible' => 'required|integer|min:0',
            ]);

            $libro = $this->libroService->crear($validated);

            return response()->json([
                'success' => true,
                'message' => 'Libro creado exitosamente',
                'data' => $libro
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
            $libro = $this->libroService->obtenerPorId($id);

            return response()->json([
                'success' => true,
                'data' => $libro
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
                'titulo' => 'sometimes|string|max:255',
                'autor' => 'sometimes|string|max:255',
                'genero' => 'sometimes|string|max:255',
                'descripcion' => 'nullable|string',
                'isbn' => 'nullable|string|unique:libros,isbn,' . $id,
                'cantidad_total' => 'sometimes|integer|min:1',
                'cantidad_disponible' => 'sometimes|integer|min:0',
            ]);

            $libro = $this->libroService->actualizar($id, $validated);

            return response()->json([
                'success' => true,
                'message' => 'Libro actualizado exitosamente',
                'data' => $libro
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
            $this->libroService->eliminar($id);

            return response()->json([
                'success' => true,
                'message' => 'Libro eliminado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}