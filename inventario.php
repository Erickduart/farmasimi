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

$mensaje = "";

// ====================== REGISTRAR NUEVO PRODUCTO ======================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agregar'])) {
    $n_producto = trim($_POST['n_producto']);
    $descripcion = trim($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $imagen = "";

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $target_file = $target_dir . time() . "_" . basename($_FILES["imagen"]["name"]);
        
        if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $target_file)) {
            $imagen = $target_file;
        }
    }

    $stmt = $conn->prepare("INSERT INTO inventario_p (n_producto, descripcion, precio, imagen) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $n_producto, $descripcion, $precio, $imagen);
    
    if ($stmt->execute()) {
        $mensaje = "✅ Producto agregado correctamente";
    } else {
        $mensaje = "❌ Error al agregar el producto";
    }
    $stmt->close();
}

// ====================== ELIMINAR PRODUCTO ======================
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM inventario_p WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $mensaje = "✅ Producto eliminado correctamente";
    }
    $stmt->close();
}

// ====================== ACTUALIZAR PRODUCTO (CON IMAGEN) ======================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['actualizar'])) {
    $id = intval($_POST['id']);
    $n_producto = trim($_POST['n_producto']);
    $descripcion = trim($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $imagen = $_POST['imagen_actual']; // Imagen anterior

    // Si se sube una nueva imagen
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $target_file = $target_dir . time() . "_" . basename($_FILES["imagen"]["name"]);
        
        if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $target_file)) {
            $imagen = $target_file;
        }
    }

    $stmt = $conn->prepare("UPDATE inventario_p SET n_producto = ?, descripcion = ?, precio = ?, imagen = ? WHERE id = ?");
    $stmt->bind_param("ssdsi", $n_producto, $descripcion, $precio, $imagen, $id);
    
    if ($stmt->execute()) {
        $mensaje = "✅ Producto actualizado correctamente";
    } else {
        $mensaje = "❌ Error al actualizar el producto";
    }
    $stmt->close();
}

// Consulta de productos
$result = $conn->query("SELECT * FROM inventario_p ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inventario de Productos - Farmacia CECyTEM</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root { --primary: #00b894; --dark: #2d3436; }
    body { font-family: 'Montserrat', sans-serif; background: #f8f9fa; margin: 0; }
    nav { background: white; padding: 15px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: fixed; width: 100%; top: 0; z-index: 1000; }
    .nav-container { max-width: 1300px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; }
    .logo { font-size: 1.6rem; font-weight: 700; color: var(--primary); }
    .logo span { color: #0984e3; }
    .container { max-width: 1300px; margin: 90px auto 40px; padding: 20px; }
    h1 { text-align: center; color: var(--dark); margin-bottom: 30px; }

    .form-container, .modal-content {
      background: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      margin-bottom: 40px;
    }

    table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-radius: 12px; overflow: hidden; }
    th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
    th { background: var(--primary); color: white; }
    tr:hover { background: #f1f1f1; }

    .btn { padding: 8px 15px; border: none; border-radius: 6px; cursor: pointer; color: white; margin: 2px; }
    .btn-editar { background: #f39c12; }
    .btn-eliminar { background: #e74c3c; }

    .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); }
    .modal-content { margin: 5% auto; width: 90%; max-width: 500px; }
    .mensaje { padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
    img.thumbnail { width: 60px; height: 60px; object-fit: cover; border-radius: 6px; }
  </style>
</head>
<body>
  <nav>
    <div class="nav-container">
      <div class="logo">🧪 Farmacia Académica <span>CECyTEM</span></div>
      <div>
        <a href="administrando.html" class="btn" style="background:var(--primary);">Volver al Panel</a>
        <a href="inicio.html" class="btn" style="background:#e74c3c;">Cerrar Sesión</a>
      </div>
    </div>
  </nav>

  <div class="container">
    <h1>Inventario de Productos</h1>

    <?php if (!empty($mensaje)): ?>
      <div class="mensaje" style="background: #d4edda; color: #155724;"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <!-- Formulario Agregar -->
    <div class="form-container">
      <h2>Agregar Nuevo Producto</h2>
      <form method="POST" enctype="multipart/form-data">
        <input type="text" name="n_producto" placeholder="Nombre del Producto" required style="width:100%; padding:10px; margin:8px 0;">
        <textarea name="descripcion" placeholder="Descripción" required style="width:100%; padding:10px; margin:8px 0; height:80px;"></textarea>
        <input type="number" name="precio" step="0.01" placeholder="Precio" required style="width:100%; padding:10px; margin:8px 0;">
        <label>Imagen del Producto:</label>
        <input type="file" name="imagen" accept="image/*" style="width:100%; padding:8px; margin:8px 0;">
        <button type="submit" name="agregar" style="background:var(--primary); color:white; padding:12px 25px; border:none; border-radius:8px; margin-top:10px;">Agregar Producto</button>
      </form>
    </div>

    <!-- Tabla -->
    <table>
      <tr>
        <th>ID</th>
        <th>Imagen</th>
        <th>Producto</th>
        <th>Descripción</th>
        <th>Precio</th>
        <th>Acciones</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td>
          <?php if ($row['imagen'] && file_exists($row['imagen'])): ?>
            <img src="<?php echo $row['imagen']; ?>" class="thumbnail">
          <?php else: ?>
            Sin imagen
          <?php endif; ?>
        </td>
        <td><strong><?php echo htmlspecialchars($row['n_producto']); ?></strong></td>
        <td><?php echo htmlspecialchars($row['descripcion']); ?></td>
        <td><strong>$<?php echo number_format($row['precio'], 2); ?></strong></td>
        <td>
          <button onclick="editarProducto(<?php echo $row['id']; ?>, '<?php echo addslashes($row['n_producto']); ?>', '<?php echo addslashes($row['descripcion']); ?>', <?php echo $row['precio']; ?>, '<?php echo $row['imagen']; ?>')" 
                  class="btn btn-editar">✏️ Modificar</button>
          <a href="?eliminar=<?php echo $row['id']; ?>" class="btn btn-eliminar" onclick="return confirm('¿Eliminar este producto?');">🗑️ Eliminar</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <!-- Modal Editar con Imagen -->
  <div id="modalEditar" class="modal">
    <div class="modal-content">
      <h2>Editar Producto</h2>
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" id="edit_id">
        <input type="hidden" name="imagen_actual" id="imagen_actual">

        <label>Nombre del Producto:</label>
        <input type="text" name="n_producto" id="edit_n_producto" required style="width:100%; padding:10px; margin:8px 0;"><br>
        
        <label>Descripción:</label>
        <textarea name="descripcion" id="edit_descripcion" required style="width:100%; padding:10px; margin:8px 0; height:80px;"></textarea><br>
        
        <label>Precio:</label>
        <input type="number" name="precio" id="edit_precio" step="0.01" required style="width:100%; padding:10px; margin:8px 0;"><br>
        
        <label>Imagen Actual:</label><br>
        <div id="imagen_preview" style="margin:10px 0;"></div>
        
        <label>Nueva Imagen (opcional):</label>
        <input type="file" name="imagen" accept="image/*" style="width:100%; padding:8px; margin:8px 0;">
        
        <button type="submit" name="actualizar" style="background:var(--primary); color:white; padding:12px 20px;">Guardar Cambios</button>
        <button type="button" onclick="cerrarModal()" style="background:#999; color:white; padding:12px 20px;">Cancelar</button>
      </form>
    </div>
  </div>

  <script>
    function editarProducto(id, nombre, descripcion, precio, imagen) {
      document.getElementById('edit_id').value = id;
      document.getElementById('edit_n_producto').value = nombre;
      document.getElementById('edit_descripcion').value = descripcion;
      document.getElementById('edit_precio').value = precio;
      document.getElementById('imagen_actual').value = imagen || '';

      // Mostrar imagen actual
      const preview = document.getElementById('imagen_preview');
      if (imagen) {
        preview.innerHTML = `<img src="${imagen}" style="max-width:150px; border-radius:8px;">`;
      } else {
        preview.innerHTML = '<p style="color:#999;">Sin imagen actual</p>';
      }

      document.getElementById('modalEditar').style.display = 'block';
    }

    function cerrarModal() {
      document.getElementById('modalEditar').style.display = 'none';
    }
  </script>
</body>
</html>
<?php $conn->close(); ?>