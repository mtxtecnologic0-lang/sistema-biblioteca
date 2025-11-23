<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Libro;
use App\Models\Usuario;
use App\Models\Prestamo;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // aca creo  los libros
        $libros = [
            [
                'titulo' => 'Relato de un Asesino',
                'autor' => 'Mario Mendonza',
                'genero' => 'Misterio terror',
                'descripcion' => 'La historia de un hombre con que termina en la carcel por un horrible asesinato pero debe recordar el "Porque" lo hizo',
                'isbn' => '978-0307474728',
                'cantidad_total' => 5,
                'cantidad_disponible' => 4,
            ],
            [
                'titulo' => 'Don Quijote de la Mancha',
                'autor' => 'Miguel de Cervantes',
                'genero' => 'Novela',
                'descripcion' => 'Las aventuras del ingenioso hidalgo',
                'isbn' => '978-8491050216',
                'cantidad_total' => 3,
                'cantidad_disponible' => 3,
            ],
            [
                'titulo' => '1984',
                'autor' => 'George Orwell',
                'genero' => 'Distopía',
                'descripcion' => 'Una visión distópica del futuro',
                'isbn' => '978-0451524935',
                'cantidad_total' => 4,
                'cantidad_disponible' => 2,
            ],
            [
                'titulo' => 'El Código Da Vinci',
                'autor' => 'Dan Brown',
                'genero' => 'Thriller',
                'descripcion' => 'Un misterio que involucra arte y religión',
                'isbn' => '978-0307474278',
                'cantidad_total' => 6,
                'cantidad_disponible' => 5,
            ],
            [
                'titulo' => 'Harry Potter y la Piedra Filosofal',
                'autor' => 'J.K. Rowling',
                'genero' => 'Fantasía',
                'descripcion' => 'El inicio de la saga del joven mago',
                'isbn' => '978-0439708180',
                'cantidad_total' => 8,
                'cantidad_disponible' => 6,
            ],
        ];

        foreach ($libros as $libro) {
            Libro::create($libro);
        }

        // aca creo los usuarios
        $usuarios = [
            [
                'nombre' => 'Joseph Daniel SSifontes',
                'email' => 'josep.for@example.com',
                'telefono' => '3001234567',
                'tipo' => 'estudiante',
                'max_prestamos' => 3,
            ],
            [
                'nombre' => 'Ana Milena Merchan',
                'email' => 'Ana.camelo@example.com',
                'telefono' => '3009876543',
                'tipo' => 'profesora',
                'max_prestamos' => 5,
            ],
            [
                'nombre' => 'Carlos Rodríguez',
                'email' => 'carlos.rodriguez@example.com',
                'telefono' => '3005551234',
                'tipo' => 'general',
                'max_prestamos' => 2,
            ],
        ];

        foreach ($usuarios as $usuario) {
            Usuario::create($usuario);
        }

        // aca Creo algunos préstamos de ejemplo
        Prestamo::create([
            'libro_id' => 1,
            'usuario_id' => 1,
            'fecha_prestamo' => Carbon::now()->subDays(5),
            'fecha_devolucion_estimada' => Carbon::now()->addDays(10),
            'estado' => 'activo',
        ]);

        Prestamo::create([
            'libro_id' => 3,
            'usuario_id' => 2,
            'fecha_prestamo' => Carbon::now()->subDays(10),
            'fecha_devolucion_estimada' => Carbon::now()->addDays(5),
            'estado' => 'activo',
        ]);

        // y actualizamos
        Usuario::find(1)->increment('libros_prestados');
        Usuario::find(2)->increment('libros_prestados');
        
        Libro::find(1)->decrement('cantidad_disponible');
        Libro::find(3)->decrement('cantidad_disponible');
        
        Libro::find(1)->actualizarDisponibilidad();
        Libro::find(3)->actualizarDisponibilidad();
    }
}