import { useState, useEffect } from 'react';
import { estadisticaService } from '../services/api';

function Estadisticas() {
  const [stats, setStats] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    cargarEstadisticas();
  }, []);

  const cargarEstadisticas = async () => {
    try {
      const response = await estadisticaService.getAll();
      setStats(response.data.data);
    } catch (error) {
      console.error(error);
    } finally {
      setLoading(false);
    }
  };

  if (loading) return <div className="text-center py-8">Cargando estadísticas...</div>;

  return (
    <div>
      <h1 className="text-3xl font-bold mb-6">Estadísticas del Sistema</h1>

      <div className="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div className="card">
          <h3 className="text-xl font-semibold mb-4">Libros Más Prestados</h3>
          <div className="space-y-2">
            {stats?.libros_populares?.slice(0, 5).map((libro, index) => (
              <div key={libro.id} className="flex justify-between items-center p-2 bg-gray-50 rounded">
                <span className="font-medium">{index + 1}. {libro.titulo}</span>
                <span className="text-sm text-gray-600">{libro.total_prestamos || 0} préstamos</span>
              </div>
            ))}
          </div>
        </div>

        <div className="card">
          <h3 className="text-xl font-semibold mb-4">Usuarios Más Activos</h3>
          <div className="space-y-2">
            {stats?.usuarios_activos?.slice(0, 5).map((usuario, index) => (
              <div key={usuario.id} className="flex justify-between items-center p-2 bg-gray-50 rounded">
                <span className="font-medium">{index + 1}. {usuario.nombre}</span>
                <span className="text-sm text-gray-600">{usuario.total_prestamos || 0} préstamos</span>
              </div>
            ))}
          </div>
        </div>
      </div>

      <div className="card">
        <h3 className="text-xl font-semibold mb-4">Distribución por Género</h3>
        <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
          {stats?.generos?.libros_por_genero?.map((genero) => (
            <div key={genero.genero} className="p-4 bg-blue-50 rounded text-center">
              <p className="font-semibold text-blue-800">{genero.genero}</p>
              <p className="text-2xl font-bold text-blue-600">{genero.total}</p>
              <p className="text-xs text-gray-600">libros</p>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}

export default Estadisticas;