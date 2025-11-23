import { useState, useEffect } from 'react';
import { estadisticasService, libroService, usuarioService, prestamoService } from '../services/api';

function Dashboard() {
  const [loading, setLoading] = useState(true);
  const [stats, setStats] = useState({
    totalLibros: 0,
    librosDisponibles: 0,
    totalUsuarios: 0,
    prestamosActivos: 0,
  });
  const [prestamosRecientes, setPrestamosRecientes] = useState([]);

  useEffect(() => {
    cargarEstadisticas();
  }, []);

  const cargarEstadisticas = async () => {
    try {
      setLoading(true);
      
      // aca se  Cargan los datos en paralelo
      const [librosRes, usuariosRes, prestamosRes] = await Promise.all([
        libroService.getAll(),
        usuarioService.getAll(),
        prestamoService.getAll(),
      ]);

      const libros = librosRes.data.data || [];
      const usuarios = usuariosRes.data.data || [];
      const prestamos = prestamosRes.data.data || [];

      //  ACa se calculan estadisticas
      setStats({
        totalLibros: libros.length,
        librosDisponibles: libros.filter(l => l.disponible).length,
        totalUsuarios: usuarios.length,
        prestamosActivos: prestamos.filter(p => !p.fecha_devolucion).length,
      });

      // Aca se ordenan prestamos por la fecha más reciente
      const recientes = [...prestamos]
        .sort((a, b) => new Date(b.fecha_prestamo) - new Date(a.fecha_prestamo))
        .slice(0, 5);
      
      setPrestamosRecientes(recientes);
    } catch (error) {
      console.error('Error al cargar estadisticas:', error);
    } finally {
      setLoading(false);
    }
  };

  if (loading) {
    return <div className="text-center py-8">Cargando estadísticas...</div>;
  }

  return (
    <div>
      <h1 className="text-3xl font-bold text-gray-800 mb-6">Dashboard</h1>

      {/* Cards o tarjetas de las estadisticas */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div className="card border-l-4 border-blue-600">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-sm text-gray-600 mb-1">Total Libros</p>
              <p className="text-3xl font-bold text-gray-800">{stats.totalLibros}</p>
            </div>
            <span style={{ fontSize: '2.5rem' }}>📚</span>
          </div>
        </div>

        <div className="card border-l-4 border-green-600">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-sm text-gray-600 mb-1">Libros Disponibles</p>
              <p className="text-3xl font-bold text-gray-800">{stats.librosDisponibles}</p>
            </div>
            <span style={{ fontSize: '2.5rem' }}>✅</span>
          </div>
        </div>

        <div className="card border-l-4 border-blue-600">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-sm text-gray-600 mb-1">Total Usuarios</p>
              <p className="text-3xl font-bold text-gray-800">{stats.totalUsuarios}</p>
            </div>
            <span style={{ fontSize: '2.5rem' }}>👥</span>
          </div>
        </div>

        <div className="card border-l-4 border-orange-600">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-sm text-gray-600 mb-1">Préstamos Activos</p>
              <p className="text-3xl font-bold text-gray-800">{stats.prestamosActivos}</p>
            </div>
            <span style={{ fontSize: '2.5rem' }}>📋</span>
          </div>
        </div>
      </div>

      {/* Prestamos recientes */}
      <div className="card">
        <h2 className="text-xl font-semibold text-gray-800 mb-4">Préstamos Recientes</h2>
        
        {prestamosRecientes.length === 0 ? (
          <p className="text-gray-600 text-center py-4">Perdona, no hay préstamos registrados</p>
        ) : (
          <div className="space-y-4">
            {prestamosRecientes.map((prestamo) => (
              <div key={prestamo.id} className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div className="flex-1">
                  <p className="font-semibold text-gray-800">
                    {prestamo.libro?.titulo || 'Libro no disponible'}
                  </p>
                  <p className="text-sm text-gray-600">
                    Usuario: {prestamo.usuario?.nombre || 'N/A'}
                  </p>
                  <p className="text-xs text-gray-500">
                    Fecha préstamo: {new Date(prestamo.fecha_prestamo).toLocaleDateString()}
                  </p>
                </div>
                <div>
                  {prestamo.fecha_devolucion ? (
                    <span className="inline-block px-2 py-1 text-xs rounded bg-green-100 text-green-800">
                      Devuelto
                    </span>
                  ) : (
                    <span className="inline-block px-2 py-1 text-xs rounded bg-orange-100 text-orange-800">
                      Activo
                    </span>
                  )}
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
}

export default Dashboard;