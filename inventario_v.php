<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Conexión a la base de datos
$host = 'localhost';
$dbname = 'farmacia';
$username = 'root';
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Consulta de todos los productos en inventario_v
$result = $conn->query("SELECT * FROM inventario_v ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inventario V - Farmacia Académica CECyTEM</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #00b894;
      --dark: #2d3436;
      --light: #f8f9fa;
    }
    body {
      font-family: 'Montserrat', sans-serif;
      background: var(--light);
      margin: 0;
    }
    nav {
      background: white;
      padding: 15px 0;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      position: fixed;
      width: 100%;
      top: 0;
      z-index: 1000;
    }
    .nav-container {
      max-width: 1300px;
      margin: 0 auto;
      padding: 0 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .logo { 
      font-size: 1.6rem; 
      font-weight: 700; 
      color: var(--primary); 
    }
    .logo span { color: #0984e3; }

    .container { 
      max-width: 1300px; 
      margin: 90px auto 40px; 
      padding: 20px; 
    }
    h1 { 
      text-align: center; 
      color: var(--dark); 
      margin-bottom: 30px; 
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      border-radius: 12px;
      overflow: hidden;
    }
    th, td { 
      padding: 15px; 
      text-align: left; 
      border-bottom: 1px solid #eee; 
    }
    th { 
      background: var(--primary); 
      color: white; 
    }
    tr:hover { background: #f1f1f1; }

    .btn {
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      color: white;
      text-decoration: none;
      font-weight: 600;
      margin-left: 10px;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav>
    <div class="nav-container">
      <div class="logo">🧪 Farmacia Académica <span>CECyTEM</span></div>
      <div>
        <a href="administrando.html" class="btn" style="background:var(--primary);">← Volver al Panel</a>
        <a href="inicio.html" class="btn" style="background:#e74c3c;">Cerrar Sesión</a>
      </div>
    </div>
  </nav>

  <div class="container">
    <h1>Inventario de Productos (V)</h1>

    <?php if ($result->num_rows > 0): ?>
      <table>
        <tr>
          <th>ID</th>
          <th>Producto</th>
          <th>Descripción</th>
          <th>Precio Unitario</th>
          <th>Total</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><strong><?php echo htmlspecialchars($row['n_producto']); ?></strong></td>
          <td><?php echo htmlspecialchars($row['descripcion']); ?></td>
          <td><strong>$<?php echo number_format($row['precio'], 2); ?></strong></td>
          <td><strong>$<?php echo number_format($row['total'], 2); ?></strong></td>
        </tr>
        <?php endwhile; ?>
      </table>
    <?php else: ?>
      <p style="text-align:center; padding:60px; font-size:1.3rem; color:#666;">
        No hay registros en el inventario todavía.
      </p>
    <?php endif; ?>
  </div>
</body>
</html>
<?php $conn->close(); ?>