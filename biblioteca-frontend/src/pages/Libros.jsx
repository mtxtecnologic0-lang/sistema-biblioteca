import { useState, useEffect } from 'react';
import { libroService } from '../services/api';

function Libros() {
  const [libros, setLibros] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [showForm, setShowForm] = useState(false);
  const [editingId, setEditingId] = useState(null);
  const [formData, setFormData] = useState({
      titulo: '',
    autor: '',
     genero: '',
    descripcion: '',
     isbn: '',
    cantidad_total: 1,
    cantidad_disponible: 1,
  });

  useEffect(() => {
    cargarLibros();
  }, []);

  const cargarLibros = async () => {
    try {
      setLoading(true);
      const response = await libroService.getAll();
      setLibros(response.data.data);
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
        await libroService.update(editingId, formData);
      } else {
        await libroService.create(formData);
      }
      await cargarLibros();
      resetForm();
    } catch (err) {
      alert(err.message);
    }
  };

  const handleEdit = (libro) => {
    setFormData(libro);
    setEditingId(libro.id);
    setShowForm(true);
  };

  const handleDelete = async (id) => {
    if (window.confirm('¿Estás seguro de eliminar este libro?')) {
      try {
        await libroService.delete(id);
        await cargarLibros();
      } catch (err) {
        alert(err.message);
      }
    }
  };

  const resetForm = () => {
    setFormData({
      titulo: '',
      autor: '',
      genero: '',
      descripcion: '',
      isbn: '',
      cantidad_total: 1,
      cantidad_disponible: 1,
    });
    setEditingId(null);
    setShowForm(false);
  };

  if (loading) return <div className="text-center py-8">Cargando...</div>;
  if (error) return <div className="text-red-600 text-center py-8">Error: {error}</div>;

  return (
    <div>
      <div className="flex justify-between items-center mb-6">
        <h1 className="text-3xl font-bold text-gray-800">Gestión de Libros</h1>
        <button 
          onClick={() => setShowForm(!showForm)} 
          className="btn-primary"
        >
          {showForm ? 'Cancelar' : 'Agregar Libro'}
        </button>
      </div>

      {showForm && (
        <div className="card mb-6">
          <h2 className="text-xl font-semibold mb-4">
            {editingId ? 'Editar Libro' : 'Nuevo Libro'}
          </h2>
          <form onSubmit={handleSubmit} className="grid grid-cols-2 gap-4">
            <div>
              <label className="label">Título *</label>
              <input
                type="text"
                required
                className="input-field"
                value={formData.titulo}
                onChange={(e) => setFormData({...formData, titulo: e.target.value})}
              />
            </div>
            <div>
              <label className="label">Autor *</label>
              <input
                type="text"
                required
                className="input-field"
                value={formData.autor}
                onChange={(e) => setFormData({...formData, autor: e.target.value})}
              />
            </div>
            <div>
              <label className="label">Género *</label>
              <input
                type="text"
                required
                className="input-field"
                value={formData.genero}
                onChange={(e) => setFormData({...formData, genero: e.target.value})}
              />
            </div>
            <div>
              <label className="label">ISBN</label>
              <input
                type="text"
                className="input-field"
                value={formData.isbn}
                onChange={(e) => setFormData({...formData, isbn: e.target.value})}
              />
            </div>
            <div>
              <label className="label">Cantidad Total *</label>
              <input
                type="number"
                required
                min="1"
                className="input-field"
                value={formData.cantidad_total}
                onChange={(e) => setFormData({...formData, cantidad_total: e.target.value})}
              />
            </div>
            <div>
              <label className="label">Cantidad Disponible *</label>
              <input
                type="number"
                required
                min="0"
                className="input-field"
                value={formData.cantidad_disponible}
                onChange={(e) => setFormData({...formData, cantidad_disponible: e.target.value})}
              />
            </div>
            <div className="col-span-2">
              <label className="label">Descripción</label>
              <textarea
                className="input-field"
                rows="3"
                value={formData.descripcion}
                onChange={(e) => setFormData({...formData, descripcion: e.target.value})}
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
        {libros.map((libro) => (
          <div key={libro.id} className="card">
            <h3 className="text-lg font-semibold text-gray-800 mb-2">{libro.titulo}</h3>
            <p className="text-sm text-gray-600 mb-1">Autor: {libro.autor}</p>
            <p className="text-sm text-gray-600 mb-1">Género: {libro.genero}</p>
            <p className="text-sm text-gray-600 mb-3">
              Disponibles: {libro.cantidad_disponible}/{libro.cantidad_total}
            </p>
            <span className={`inline-block px-2 py-1 text-xs rounded ${libro.disponible ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`}>
              {libro.disponible ? 'Disponible' : 'No disponible'}
            </span>
            <div className="mt-4 flex gap-2">
              <button onClick={() => handleEdit(libro)} className="btn-primary text-sm">
                Editar
              </button>
              <button onClick={() => handleDelete(libro.id)} className="btn-danger text-sm">
                Eliminar
              </button>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}

export default Libros;