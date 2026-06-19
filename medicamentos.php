<?php
// medicamentos.php
$host = 'localhost';
$dbname = 'farmacia';
$username = 'root';
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Obtener productos desde la base de datos
$result = $conn->query("SELECT * FROM inventario_p ORDER BY id");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Catálogo de medicamentos - Farmacia Académica CECyTEM">
    <title>Medicamentos - Farmacia Académica CECyTEM</title>
    <style>
        :root {
            --primary: #00b894;
            --secondary: #0984e3;
            --dark: #2d3436;
            --accent: #ff7675;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: var(--dark);
            padding-top: 80px;
        }
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(10px);
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }
        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .logo {
            font-size: 1.6rem;
            font-weight: bold;
            color: var(--primary);
            text-decoration: none;
        }
        .nav-links {
            display: flex;
            gap: 25px;
            list-style: none;
        }
        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
        }
        .nav-links a:hover { color: var(--primary); }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        h1 {
            text-align: center;
            font-size: 2.8rem;
            margin-bottom: 40px;
        }
        .productos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }
        .producto-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        .producto-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        .producto-img {
            height: 180px;
            background: #f1f2f6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
        }
        .producto-info {
            padding: 20px;
            text-align: center;
        }
        .precio {
            font-size: 1.7rem;
            font-weight: bold;
            color: var(--primary);
            margin: 10px 0;
        }
        .btn-agregar {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav>
        <div class="nav-container">
            <a href="inicio.html" class="logo">🧪 Farmacia Académica <span style="color:var(--secondary)">CECyTEM</span></a>
            <ul class="nav-links">
                <li><a href="inicio.html">Inicio</a></li>
                <li><a href="medicamentos.php">Medicamentos</a></li>
                <li><a href="ofertas.html">Ofertas</a></li>
                <li><a href="reseñas.html">Reseñas</a></li>
                <li><a href="contacto.html">Contacto</a></li>
            </ul>
            <a href="carrito.php" class="cart-icon">🛒 <span id="cart-count" style="background:#ff7675;color:white;padding:2px 7px;border-radius:50%;font-size:0.8rem;">0</span></a>
        </div>
    </nav>

    <div class="container">
        <h1>Catálogo de Medicamentos</h1>
        <div class="productos-grid">
            <?php while ($row = $result->fetch_assoc()): ?>
            <div class="producto-card">
                <div class="producto-img">
                    <?php if ($row['imagen']): ?>
                        <img src="<?php echo $row['imagen']; ?>" alt="<?php echo $row['n_producto']; ?>" style="width:100%; height:100%; object-fit:cover;">
                    <?php else: ?>
                        💊
                    <?php endif; ?>
                </div>
                <div class="producto-info">
                    <h3><?php echo htmlspecialchars($row['n_producto']); ?></h3>
                    <p style="color:#555; font-size:0.95rem;"><?php echo htmlspecialchars($row['descripcion']); ?></p>
                    <div class="precio">$<?php echo number_format($row['precio'], 2); ?></div>
                    <button onclick="agregarAlCarrito(<?php echo $row['id']; ?>, '<?php echo addslashes($row['n_producto']); ?>', <?php echo $row['precio']; ?>)" 
                            class="btn-agregar">
                        Agregar al Carrito
                    </button>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script>
        let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

        window.agregarAlCarrito = function(id, nombre, precio) {
            const existente = carrito.find(item => item.id === id);
            if (existente) {
                existente.cantidad++;
            } else {
                carrito.push({ id: id, nombre: nombre, precio: precio, cantidad: 1 });
            }
            localStorage.setItem('carrito', JSON.stringify(carrito));
            document.getElementById('cart-count').textContent = carrito.reduce((a, b) => a + b.cantidad, 0);
            alert('✅ ' + nombre + ' agregado al carrito');
        };

        // Actualizar contador al cargar
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('cart-count').textContent = carrito.reduce((a, b) => a + b.cantidad, 0);
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>