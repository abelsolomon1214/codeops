import { Link, Outlet } from "react-router-dom";

function Layout() {
  return (
    <>
      <header className="site-header">
        <nav className="nav-bar">
          <Link to="/" className="logo">
            Addis Eats
          </Link>

          <div className="nav-links">
            <Link to="/">Home</Link>
            <Link to="/menu">Menu</Link>
            <Link to="/cart">Cart</Link>
            <Link to="/checkout">Checkout</Link>
          </div>
        </nav>
      </header>

      <main>
        <Outlet />
      </main>

      <footer className="site-footer">
        <p>© 2026 Addis Eats. All rights reserved.</p>
      </footer>
    </>
  );
}

export default Layout;