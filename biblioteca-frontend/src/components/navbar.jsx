import { Link } from 'react-router-dom';

function Navbar() {
  return (
    <nav className="bg-blue-600 text-white shadow-lg">
      <div className="container mx-auto px-4">
        <div className="flex items-center justify-between h-16">
          <Link to="/" className="text-2xl font-bold">
            📚 Biblioteca
          </Link>
          
          <div className="flex space-x-4">
            <Link 
              to="/" 
              className="px-3 py-2 rounded-md hover:bg-blue-700 transition-colors"
            >
              Dashboard
            </Link>
            <Link 
              to="/libros" 
              className="px-3 py-2 rounded-md hover:bg-blue-700 transition-colors"
            >
              Libros
            </Link>
            <Link 
              to="/usuarios" 
              className="px-3 py-2 rounded-md hover:bg-blue-700 transition-colors"
            >
              Usuarios
            </Link>
            <Link 
              to="/prestamos" 
              className="px-3 py-2 rounded-md hover:bg-blue-700 transition-colors"
            >
              Préstamos
            </Link>
            <Link 
              to="/estadisticas" 
              className="px-3 py-2 rounded-md hover:bg-blue-700 transition-colors"
            >
              Estadísticas
            </Link>
          </div>
        </div>
      </div>
    </nav>
  );
}

export default Navbar;