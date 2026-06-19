<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Carrito de Compras - Farmacia Académica CECyTEM">
  <title>Carrito - Farmacia Académica CECyTEM</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&amp;family=Roboto+Slab:wght@600;700&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --primary: #00b894;
      --secondary: #0984e3;
      --dark: #2d3436;
      --light: #f8f9fa;
      --accent: #ff7675;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Roboto', system-ui, sans-serif;
      background-color: var(--light);
      color: var(--dark);
      padding-top: 80px;
    }

    h1, h2 { font-family: 'Roboto Slab', serif; }

    nav {
      position: fixed;
      top: 0;
      width: 100%;
      background: rgba(255,255,255,0.98);
      backdrop-filter: blur(12px);
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      z-index: 1000;
    }

    .nav-container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 0 25px;
      height: 78px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-size: 1.7rem;
      font-weight: 700;
      color: var(--primary);
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .nav-links {
      display: flex;
      gap: 30px;
      list-style: none;
    }

    .nav-links a {
      text-decoration: none;
      color: var(--dark);
      font-weight: 500;
    }

    .nav-links a:hover { color: var(--primary); }

    .container {
      max-width: 1300px;
      margin: 0 auto;
      padding: 40px 20px;
    }

    h1 {
      text-align: center;
      font-size: 2.8rem;
      margin-bottom: 40px;
    }

    .cart-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
    }

    /* === IZQUIERDA - Lista de productos === */
    .cart-items-section {
      background: white;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.08);
      padding: 30px;
      max-height: 75vh;
      overflow-y: auto;
      scrollbar-width: thin;
    }

    .cart-items-section::-webkit-scrollbar {
      width: 8px;
    }

    .cart-items-section::-webkit-scrollbar-thumb {
      background: var(--primary);
      border-radius: 20px;
    }

    .cart-item {
      display: flex;
      align-items: center;
      gap: 20px;
      padding: 18px 0;
      border-bottom: 1px solid #eee;
    }

    .cart-item:last-child { border-bottom: none; }

    .item-img {
      font-size: 3.2rem;
      width: 70px;
      text-align: center;
    }

    .item-info {
      flex: 1;
    }

    .quantity-controls {
      display: flex;
      align-items: center;
      gap: 12px;
      background: #f8f9fa;
      padding: 6px 14px;
      border-radius: 50px;
    }

    .quantity-controls button {
      width: 36px;
      height: 36px;
      border: none;
      background: white;
      border-radius: 50%;
      cursor: pointer;
    }

    /* === DERECHA - Resumen === */
    .cart-summary {
      background: white;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.08);
      padding: 40px 35px;
      height: fit-content;
      position: sticky;
      top: 100px;
    }

    .total-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 18px;
      font-size: 1.15rem;
    }

    .grand-total {
      font-size: 2rem;
      font-weight: bold;
      color: var(--primary);
      border-top: 2px solid #eee;
      padding-top: 20px;
      margin-top: 20px;
    }

    .btn {
      width: 100%;
      padding: 18px;
      background: var(--primary);
      color: white;
      border: none;
      border-radius: 50px;
      font-size: 1.25rem;
      font-weight: 600;
      cursor: pointer;
      margin-top: 25px;
      transition: all 0.3s;
    }

    .btn:hover {
      background: #00a085;
      transform: translateY(-4px);
    }

    .remove-btn {
      color: var(--accent);
      background: none;
      border: none;
      font-size: 1.6rem;
      cursor: pointer;
    }

    .cart-empty {
      grid-column: 1 / -1;
      text-align: center;
      padding: 120px 20px;
      font-size: 1.4rem;
    }

    footer {
      background: var(--dark);
      color: white;
      text-align: center;
      padding: 50px 20px;
      margin-top: 100px;
    }

    @media (max-width: 992px) {
      .cart-grid {
        grid-template-columns: 1fr;
      }
      .cart-summary {
        position: static;
      }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav>
    <div class="nav-container">
      <a href="inicio.html" class="logo">
        🧪 Farmacia Académica <span style="color:var(--secondary)">CECyTEM</span>
      </a>
      <ul class="nav-links">
        <li><a href="inicio.html">Inicio</a></li>
        <li><a href="medicamentos.php">Medicamentos</a></li>
        <li><a href="ofertas.html">Ofertas</a></li>
        <li><a href="reseñas.html">Reseñas</a></li>
        <li><a href="contacto.html">Contacto</a></li>
      </ul>
      <a href="carrito.php" style="font-size:1.8rem;">🛒 <span id="cart-count-top" style="background:#ff7675;color:white;padding:2px 7px;border-radius:50%;font-size:0.8rem;">0</span></a>
    </div>
  </nav>

  <div class="container">
    <h1>🛒 Tu Carrito de Compras</h1>

    <div class="cart-grid" id="cart-content">
      <!-- JavaScript llenará esta área -->
    </div>
  </div>

  

  <script>
    let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

    function renderCarrito() {
      const content = document.getElementById('cart-content');
      
      if (carrito.length === 0) {
        content.innerHTML = `
          <div class="cart-empty">
            <h2>Tu carrito está vacío</h2>
            <p>¡Agrega productos desde el catálogo!</p>
            <a href="medicamentos.php" style="display:inline-block;margin-top:30px;padding:16px 40px;background:var(--primary);color:white;border-radius:50px;text-decoration:none;">
              Ver Catálogo
            </a>
          </div>
        `;
        actualizarContador();
        return;
      }

      let itemsHTML = `<div class="cart-items-section">`;

      carrito.forEach((item, index) => {
        itemsHTML += `
          <div class="cart-item">
            <div class="item-img">${item.img || '💊'}</div>
            <div class="item-info">
              <h3>${item.nombre}</h3>
              <p style="color:#666;">$${item.precio} MXN c/u</p>
            </div>
            <div class="quantity-controls">
              <button onclick="cambiarCantidad(${index}, -1)">–</button>
              <span style="font-weight:600; min-width:35px; text-align:center;">${item.cantidad}</span>
              <button onclick="cambiarCantidad(${index}, 1)">+</button>
            </div>
            <div style="text-align:right; min-width:110px;">
              <p style="font-weight:700; font-size:1.35rem; color:var(--primary);">$${(item.precio * item.cantidad)}</p>
              <button onclick="eliminarProducto(${index})" class="remove-btn">🗑️</button>
            </div>
          </div>
        `;
      });

      itemsHTML += `</div>`;

      // Resumen derecho
      const subtotal = carrito.reduce((sum, item) => sum + (item.precio * item.cantidad), 0);

      itemsHTML += `
        <div class="cart-summary">
          <h2>Resumen del Pedido</h2>
          <div class="total-row">
            <span>Productos (${carrito.length})</span>
            <span>$${subtotal}</span>
          </div>
          <div class="total-row">
            <span>Envío</span>
            <span style="color:green;">Gratis</span>
          </div>
          <div class="grand-total">
            Total a pagar: $${subtotal}
          </div>
          <button onclick="finalizarCompra()" class="btn">Finalizar Compra</button>
          <button onclick="vaciarCarrito()" style="background:#f1f2f6; color:#333; margin-top:12px;" class="btn">Vaciar Carrito</button>
        </div>
      `;

      content.innerHTML = itemsHTML;
      actualizarContador();
    }

    function cambiarCantidad(index, cambio) {
      carrito[index].cantidad += cambio;
      if (carrito[index].cantidad < 1) carrito[index].cantidad = 1;
      localStorage.setItem('carrito', JSON.stringify(carrito));
      renderCarrito();
    }

    function eliminarProducto(index) {
      carrito.splice(index, 1);
      localStorage.setItem('carrito', JSON.stringify(carrito));
      renderCarrito();
    }

    function vaciarCarrito() {
      if (confirm("¿Deseas vaciar todo el carrito?")) {
        carrito = [];
        localStorage.setItem('carrito', JSON.stringify(carrito));
        renderCarrito();
      }
    }

    function finalizarCompra() {
      if (carrito.length === 0) return;
      alert("🎉 ¡Gracias por tu compra!\n\nTu pedido ha sido recibido correctamente.");
      carrito = [];
      localStorage.setItem('carrito', JSON.stringify(carrito));
      renderCarrito();
    }

    function actualizarContador() {
      const total = carrito.reduce((sum, item) => sum + item.cantidad, 0);
      document.getElementById('cart-count-top').textContent = total;
    }

    document.addEventListener('DOMContentLoaded', renderCarrito);
  </script>
</body>
</html>