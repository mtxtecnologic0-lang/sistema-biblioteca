📚 SISTEMA DE GESTIÓB DE BIBLIOTECA.

Sistema completo de gestión para bibliotecas desarrollado con Laravel y React, que permite administrar libros, usuarios y préstamos de manera eficiente.
🚀 Características Principales

✅ CRUD Completo de Libros: Gestión de títulos, autores, géneros, ISBN y disponibilidad
✅ Gestión de Usuarios: Registro de usuarios con control de límites de préstamo
✅ Sistema de Préstamos: Control de fechas, devoluciones y alertas de vencimiento
✅ Dashboard con Estadísticas: Visualización en tiempo real del estado de la biblioteca
✅ Validaciones Robustas: Tanto en frontend como backend
✅ Diseño Responsivo: Funciona perfectamente en dispositivos móviles
✅ Arquitectura Limpia: Siguiendo principios SOLID y mejores prácticas

🛠️ Tecnologías Utilizadas
Backend

Laravel 11 - Framework PHP
MySQL - Base de datos
API RESTful - Arquitectura de servicios

Frontend

React 18 - Librería de UI
React Router - Navegación
Axios - Cliente HTTP
CSS Puro - Estilos personalizados

📋 Requisitos Previos

PHP >= 8.2
Composer
Node.js >= 18.x
MySQL >= 8.0
Git

⚙️ Instalación
1. Clonar el repositorio
bashgit clone https://github.com/TU_USUARIO/biblioteca-app.git
cd biblioteca-app
2. Configurar el Backend (Laravel)
bash# Instalar dependencias de PHP
composer install

# Copiar archivo de configuración
cp .env.example .env

# Generar clave de aplicación
php artisan key:generate

# Configurar base de datos en .env
# DB_DATABASE=biblioteca_db
# DB_USERNAME=root
# DB_PASSWORD=

# Ejecutar migraciones
php artisan migrate

# (Opcional) Ejecutar seeders para datos de prueba
php artisan db:seed

# Iniciar servidor de desarrollo
php artisan serve
El backend estará disponible en: http://localhost:8000
3. Configurar el Frontend (React)
bash# Navegar a la carpeta del frontend
cd biblioteca-frontend

# Instalar dependencias
npm install

# Iniciar servidor de desarrollo
npm run dev
El frontend estará disponible en: http://localhost:5173
📊 Estructura del Proyecto
biblioteca-app/
├── app/
│   ├── Http/
│   │   └── Controllers/      # Controladores de la API
│   ├── Models/               # Modelos Eloquent
│   └── Services/             # Lógica de negocio
├── database/
│   └── migrations/           # Migraciones de base de datos
├── routes/
│   └── api.php               # Rutas de la API
├── biblioteca-frontend/
│   ├── src/
│   │   ├── components/       # Componentes reutilizables
│   │   ├── pages/            # Páginas principales
│   │   ├── services/         # Servicios API
│   │   └── styles/           # Estilos CSS
│   └── public/               # Archivos estáticos
└── README.md
🔌 Endpoints de la API
Libros

GET /api/libros - Obtener todos los libros
POST /api/libros - Crear un libro
GET /api/libros/{id} - Obtener un libro específico
PUT /api/libros/{id} - Actualizar un libro
DELETE /api/libros/{id} - Eliminar un libro

Usuarios

GET /api/usuarios - Obtener todos los usuarios
POST /api/usuarios - Crear un usuario
GET /api/usuarios/{id} - Obtener un usuario específico
PUT /api/usuarios/{id} - Actualizar un usuario
DELETE /api/usuarios/{id} - Eliminar un usuario

Préstamos

GET /api/prestamos - Obtener todos los préstamos
POST /api/prestamos - Crear un préstamo
GET /api/prestamos/{id} - Obtener un préstamo específico
POST /api/prestamos/{id}/devolver - Registrar devolución

Estadísticas

GET /api/estadisticas - Obtener estadísticas generales

🧪 Pruebas
Ejecutar pruebas unitarias
bash# Backend
php artisan test

# Frontend (si se implementan)
cd biblioteca-frontend
npm test
📝 Funcionalidades Implementadas
Gestión de Libros

Crear, leer, actualizar y eliminar libros
Control de inventario (cantidad total y disponible)
Clasificación por géneros
Registro de ISBN

Gestión de Usuarios

Registro de usuarios con datos de contacto
Tipos de usuario (Estudiante, Profesor, etc.)
Límite personalizable de préstamos por usuario
Control de usuarios activos/inactivos

Sistema de Préstamos

Registro de préstamos con fechas
Validación de disponibilidad de libros
Alertas visuales por estado:

🟢 Devuelto
🔵 Activo (en plazo)
🟠 Por vencer (3 días o menos)
🔴 Vencido


Historial completo de préstamos

Dashboard

Estadísticas en tiempo real
Total de libros y disponibilidad
Usuarios registrados
Préstamos activos
Últimos 5 préstamos realizados

🔒 Validaciones
Backend (Laravel)

Validación de datos de entrada
Reglas de negocio implementadas
Manejo de errores con mensajes claros

Frontend (React)

Validación en formularios
Mensajes de error en tiempo real
Confirmaciones antes de eliminar


Dashboard

Gestión de Libros

Gestión de Préstamos

👨‍💻 Autor
Joseph Daniel Sifontes Forero

Email: mtxtecnologic0@gmail.com
LinkedIn: www.linkedin.com/in/joseph-daniel-sifontes-441412365 
GitHub: https://github.com/mtxtecnologic0-lang

📄 Licencia
Este proyecto fue desarrollado como parte de una prueba técnica para -> ![alt text](image.png). Kon EMpleo.