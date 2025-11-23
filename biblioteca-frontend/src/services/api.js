import axios from 'axios';

const API_URL = 'http://localhost:8000/api';

const api = axios.create({
  baseURL: API_URL,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
});

// Este es el Interceptor para manejar errores 
api.interceptors.response.use(
  (response) => response,
  (error) => {
    const message = error.response?.data?.message || error.message || 'Error en la solicitud';
    return Promise.reject(new Error(message));
  }
);

// el servicio de Libros
export const libroService = {
  getAll: () => api.get('/libros'),
  getById: (id) => api.get(`/libros/${id}`),
  create: (data) => api.post('/libros', data),
  update: (id, data) => api.put(`/libros/${id}`, data),
  delete: (id) => api.delete(`/libros/${id}`),
  getDisponibles: () => api.get('/libros?disponible=1'),
};

// el servicio de Usuarios
export const usuarioService = {
  getAll: () => api.get('/usuarios'),
  getById: (id) => api.get(`/usuarios/${id}`),
  create: (data) => api.post('/usuarios', data),
  update: (id, data) => api.put(`/usuarios/${id}`, data),
  delete: (id) => api.delete(`/usuarios/${id}`),
  getActivos: () => api.get('/usuarios?activo=1'),
};

// el servicio de Prestamos
export const prestamoService = {
  getAll: () => api.get('/prestamos'),
  getById: (id) => api.get(`/prestamos/${id}`),
  create: (data) => api.post('/prestamos', data),
  update: (id, data) => api.put(`/prestamos/${id}`, data),
  devolver: (id) => api.post(`/prestamos/${id}/devolver`),
  getActivos: () => api.get('/prestamos?estado=activo'),
  getPorUsuario: (usuarioId) => api.get(`/prestamos?usuario_id=${usuarioId}`),
};

// el servicio de Estadisticas
export const estadisticasService = {
  getGeneral: () => api.get('/estadisticas'),
  getPorGenero: () => api.get('/estadisticas/generos'),
  getPrestamosRecientes: () => api.get('/estadisticas/prestamos-recientes'),
};