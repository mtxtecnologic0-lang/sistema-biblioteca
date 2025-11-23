import { useState, useEffect } from 'react';
import { usuarioService } from '../services/api';

function Usuarios() {
  const [usuarios, setUsuarios] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [showForm, setShowForm] = useState(false);
  const [editingId, setEditingId] = useState(null);
  const [formData, setFormData] = useState({
       nombre: '',
      email: '',
    telefono: '',
      direccion: '',
    tipo: 'general',
    max_prestamos: 3,
  });

  useEffect(() => {
    cargarUsuarios();
  }, []);

  const cargarUsuarios = async () => {
    try {
      setLoading(true);
      const response = await usuarioService.getAll();
      setUsuarios(response.data.data);
    } catch (err) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      if (editingId) {
        await usuarioService.update(editingId, formData);
      } else {
        await usuarioService.create(formData);
      }
      await cargarUsuarios();
      resetForm();
    } catch (err) {
      alert(err.message);
    }
  };

  const handleEdit = (usuario) => {
    setFormData(usuario);
    setEditingId(usuario.id);
    setShowForm(true);
  };

  const handleDelete = async (id) => {
    if (window.confirm('¿Estás seguro de eliminar este usuario?')) {
      try {
        await usuarioService.delete(id);
        await cargarUsuarios();
      } catch (err) {
        alert(err.message);
      }
    }
  };

  const resetForm = () => {
    setFormData({
      nombre: '',
      email: '',
      telefono: '',
      direccion: '',
      tipo: 'general',
      max_prestamos: 3,
    });
    setEditingId(null);
    setShowForm(false);
  };

  if (loading) return <div className="text-center py-8">Cargando...</div>;
  if (error) return <div className="text-red-600 text-center py-8">Error: {error}</div>;

  return (
    <div>
      <div className="flex justify-between items-center mb-6">
        <h1 className="text-3xl font-bold text-gray-800">Gestión de Usuarios</h1>
        <button 
          onClick={() => setShowForm(!showForm)} 
          className="btn-primary"
        >
          {showForm ? 'Cancelar' : 'Agregar Usuario'}
        </button>
      </div>

      {showForm && (
        <div className="card mb-6">
          <h2 className="text-xl font-semibold mb-4">
            {editingId ? 'Editar Usuario' : 'Nuevo Usuario'}
          </h2>
          <form onSubmit={handleSubmit} className="grid grid-cols-2 gap-4">
            <div>
              <label className="label">Nombre *</label>
              <input
                type="text"
                required
                className="input-field"
                value={formData.nombre}
                onChange={(e) => setFormData({...formData, nombre: e.target.value})}
              />
            </div>
            <div>
              <label className="label">Email *</label>
              <input
                type="email"
                required
                className="input-field"
                value={formData.email}
                onChange={(e) => setFormData({...formData, email: e.target.value})}
              />
            </div>
            <div>
              <label className="label">Teléfono</label>
              <input
                type="text"
                className="input-field"
                value={formData.telefono}
                onChange={(e) => setFormData({...formData, telefono: e.target.value})}
              />
            </div>
            <div>
              <label className="label">Tipo *</label>
              <select
                required
                className="input-field"
                value={formData.tipo}
                onChange={(e) => setFormData({...formData, tipo: e.target.value})}
              >
                <option value="general">General</option>
                <option value="estudiante">Estudiante</option>
                <option value="profesor">Profesor</option>
              </select>
            </div>
            <div>
              <label className="label">Máximo de Préstamos *</label>
              <input
                type="number"
                required
                min="1"
                className="input-field"
                value={formData.max_prestamos}
                onChange={(e) => setFormData({...formData, max_prestamos: e.target.value})}
              />
            </div>
            <div className="col-span-2">
              <label className="label">Dirección</label>
              <textarea
                className="input-field"
                rows="2"
                value={formData.direccion}
                onChange={(e) => setFormData({...formData, direccion: e.target.value})}
              />
            </div>
            <div className="col-span-2 flex gap-2">
              <button type="submit" className="btn-primary">
                {editingId ? 'Actualizar' : 'Guardar'}
              </button>
              <button type="button" onClick={resetForm} className="btn-secondary">
                Cancelar
              </button>
            </div>
          </form>
        </div>
      )}

      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        {usuarios.map((usuario) => (
          <div key={usuario.id} className="card">
            <h3 className="text-lg font-semibold text-gray-800 mb-2">{usuario.nombre}</h3>
            <p className="text-sm text-gray-600 mb-1">📧 {usuario.email}</p>
            {usuario.telefono && (
              <p className="text-sm text-gray-600 mb-1">📱 {usuario.telefono}</p>
            )}
            <p className="text-sm text-gray-600 mb-1">Tipo: {usuario.tipo}</p>
            <p className="text-sm text-gray-600 mb-3">
              Préstamos: {usuario.libros_prestados}/{usuario.max_prestamos}
            </p>
            <span className={`inline-block px-2 py-1 text-xs rounded ${usuario.activo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`}>
              {usuario.activo ? 'Activo' : 'Inactivo'}
            </span>
            <div className="mt-4 flex gap-2">
              <button onClick={() => handleEdit(usuario)} className="btn-primary text-sm">
                Editar
              </button>
              <button onClick={() => handleDelete(usuario.id)} className="btn-danger text-sm">
                Eliminar
              </button>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}

export default Usuarios;