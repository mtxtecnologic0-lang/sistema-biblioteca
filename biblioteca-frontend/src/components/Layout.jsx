import { NavLink, Outlet } from 'react-router-dom';
import '../styles/Layout.css';

function Layout() {
  return (
    <div className="layout">
      {/* Varra lateral */}
      <aside className="sidebar">
        <div className="sidebar-header">
          <h2 className="sidebar-title">📚 BiblioApp - J.D.S</h2>
        </div>
        
        <nav className="sidebar-nav">
          <NavLink 
            to="/" 
            className={({ isActive }) => isActive ? 'nav-link active' : 'nav-link'}
            end
          >
            <span className="nav-icon">📊</span>
            Dashboard
          </NavLink>
          
          <NavLink 
            to="/libros"
            className={({ isActive }) => isActive ? 'nav-link active' : 'nav-link'}
          >
            <span className="nav-icon">📖</span>
            Libros
          </NavLink>
          
          <NavLink 
            to="/usuarios"
            className={({ isActive }) => isActive ? 'nav-link active' : 'nav-link'}
          >
            <span className="nav-icon">👥</span>
            Usuarios
          </NavLink>
          
          <NavLink 
            to="/prestamos"
            className={({ isActive }) => isActive ? 'nav-link active' : 'nav-link'}
          >
            <span className="nav-icon">📋</span>
            Préstamos
          </NavLink>
        </nav>
      </aside>

      {/* el main  del Content */}
      <div className="main-content">
        <header className="main-header">
          <h1 className="header-title">Sistema de Gestión Bibliotecaria</h1>
        </header>
        
        <main className="content-area">
          <Outlet />
        </main>
      </div>
    </div>
  );
}

export default Layout;