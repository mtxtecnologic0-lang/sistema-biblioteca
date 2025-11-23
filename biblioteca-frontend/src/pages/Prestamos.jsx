import { useState, useEffect } from 'react';
import { prestamoService, libroService, usuarioService } from '../services/api';

function Prestamos() {
  const [prestamos, setPrestamos] = useState([]);
  const [libros, setLibros] = useState([]);
  const [usuarios, setUsuarios] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [showForm, setShowForm] = useState(false);
  const [formData, setFormData] = useState({
       libro_id: '',
      usuario_id: '',
    fecha_prestamo: new Date().toISOString().split('T')[0],
    fecha_devolucion_estimada: '',
     observaciones: '',
  });

  useEffect(() => {
    cargarDatos();
  }, []);

  const cargarDatos = async () => {
    try {
      setLoading(true);
      const [prestamosRes, librosRes, usuariosRes] = await Promise.all([
        prestamoService.getAll(),
        libroService.getAll(),
        usuarioService.getAll()
      ]);
      setPrestamos(prestamosRes.data.data);
      setLibros(librosRes.data.data);
      setUsuarios(usuariosRes.data.data);
    } catch (err) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      await prestamoService.create(formData);
      await cargarDatos();
      resetForm();
    } catch (err) {
      alert(err.message);
    }
  };

  const handleDevolver = async (id) => {
    if (window.confirm('¿Confirmar devolución de este préstamo?')) {
      try {
        await prestamoService.devolver(id, {
          fecha_devolucion_real: new Date().toISOString().split('T')[0]
        });
        await cargarDatos();
      } catch (err) {
        alert(err.message);
      }
    }
  };

  const handleDelete = async (id) => {
    if (window.confirm('¿Estás seguro de eliminar este préstamo?')) {
      try {
        await prestamoService.delete(id);
        await cargarDatos();
      } catch (err) {
        alert(err.message);
      }
    }
  };

  const resetForm = () => {
    setFormData({
      libro_id: '',
      usuario_id: '',
      fecha_prestamo: new Date().toISOString().split('T')[0],
      fecha_devolucion_estimada: '',
      observaciones: '',
    });
    setShowForm(false);
  };

  if (loading) return <div className="text-center py-8">Cargando...</div>;
  if (error) return <div className="text-red-600 text-center py-8">Error: {error}</div>;

  return (
    <div>
      <div className="flex justify-between items-center mb-6">
        <h1 className="text-3xl font-bold text-gray-800">Gestión de Préstamos</h1>
        <button 
          onClick={() => setShowForm(!showForm)} 
          className="btn-primary"
        >
          {showForm ? 'Cancelar' : 'Nuevo Préstamo'}
        </button>
      </div>

      {showForm && (
        <div className="card mb-6">
          <h2 className="text-xl font-semibold mb-4">Nuevo Préstamo</h2>
          <form onSubmit={handleSubmit} className="grid grid-cols-2 gap-4">
            <div>
              <label className="label">Usuario *</label>
              <select
                required
                className="input-field"
                value={formData.usuario_id}
                onChange={(e) => setFormData({...formData, usuario_id: e.target.value})}
              >
                <option value="">Seleccione un usuario</option>
                {usuarios.map((usuario) => (
                  <option key={usuario.id} value={usuario.id}>
                    {usuario.nombre} - {usuario.email}
                  </option>
                ))}
              </select>
            </div>
            <div>
              <label className="label">Libro *</label>
              <select
                required
                className="input-field"
                value={formData.libro_id}
                onChange={(e) => setFormData({...formData, libro_id: e.target.value})}
              >
                <option value="">Seleccione un libro</option>
                {libros.filter(l => l.disponible).map((libro) => (
                  <option key={libro.id} value={libro.id}>
                    {libro.titulo} - {libro.autor}
                  </option>
                ))}
              </select>
            </div>
            <div>
              <label className="label">Fecha de Préstamo *</label>
              <input
                type="date"
                required
                className="input-field"
                value={formData.fecha_prestamo}
                onChange={(e) => setFormData({...formData, fecha_prestamo: e.target.value})}
              />
            </div>
            <div>
              <label className="label">Fecha de Devolución Estimada *</label>
              <input
                type="date"
                required
                className="input-field"
                value={formData.fecha_devolucion_estimada}
                onChange={(e) => setFormData({...formData, fecha_devolucion_estimada: e.target.value})}
              />
            </div>
            <div className="col-span-2">
              <label className="label">Observaciones</label>
              <textarea
                className="input-field"
                rows="2"
                value={formData.observaciones}
                onChange={(e) => setFormData({...formData, observaciones: e.target.value})}
              />
            </div>
            <div className="col-span-2 flex gap-2">
              <button type="submit" className="btn-primary">Guardar</button>
              <button type="button" onClick={resetForm} className="btn-secondary">Cancelar</button>
            </div>
          </form>
        </div>
      )}

      <div className="space-y-4">
        {prestamos.map((prestamo) => (
          <div key={prestamo.id} className="card">
            <div className="flex justify-between items-start">
              <div className="flex-1">
                <h3 className="text-lg font-semibold text-gray-800">
                  📚 {prestamo.libro?.titulo}
                </h3>
                <p className="text-sm text-gray-600">👤 {prestamo.usuario?.nombre}</p>
                <div className="mt-2 text-sm text-gray-600">
                  <p>📅 Préstamo: {new Date(prestamo.fecha_prestamo).toLocaleDateString()}</p>
                  <p>📅 Devolución estimada: {new Date(prestamo.fecha_devolucion_estimada).toLocaleDateString()}</p>
                  {prestamo.fecha_devolucion_real && (
                    <p>✅ Devuelto: {new Date(prestamo.fecha_devolucion_real).toLocaleDateString()}</p>
                  )}
                </div>
                {prestamo.observaciones && (
                  <p className="mt-2 text-sm text-gray-500">💬 {prestamo.observaciones}</p>
                )}
              </div>
              <div className="flex flex-col items-end gap-2">
                <span className={`px-3 py-1 text-sm rounded ${
                  prestamo.estado === 'activo' ? 'bg-blue-100 text-blue-800' :
                  prestamo.estado === 'devuelto' ? 'bg-green-100 text-green-800' :
                  'bg-red-100 text-red-800'
                }`}>
                  {prestamo.estado}
                </span>
                {prestamo.estado === 'activo' && (
                  <button 
                    onClick={() => handleDevolver(prestamo.id)} 
                    className="btn-primary text-sm"
                  >
                    Devolver
                  </button>
                )}
                {prestamo.estado === 'devuelto' && (
                  <button 
                    onClick={() => handleDelete(prestamo.id)} 
                    className="btn-danger text-sm"
                  >
                    Eliminar
                  </button>
                )}
              </div>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}
export default Prestamos;