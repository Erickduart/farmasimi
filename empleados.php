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

// ====================== REGISTRAR NUEVO USUARIO ======================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registrar'])) {
    $nuevo_usuario = trim($_POST['nuevo_usuario']);
    $nueva_contrasena = trim($_POST['nueva_contrasena']);
    
    if (!empty($nuevo_usuario) && !empty($nueva_contrasena)) {
        $stmt = $conn->prepare("INSERT INTO admin (usuario, contrasena) VALUES (?, ?)");
        $stmt->bind_param("ss", $nuevo_usuario, $nueva_contrasena);
        
        if ($stmt->execute()) {
            $mensaje = "✅ Usuario registrado correctamente";
        } else {
            $mensaje = "❌ Error: El usuario ya existe";
        }
        $stmt->close();
    } else {
        $mensaje = "❌ Completa todos los campos";
    }
}

// ====================== ELIMINAR USUARIO ======================
if (isset($_GET['eliminar'])) {
    $usuario_eliminar = $_GET['eliminar'];
    $stmt = $conn->prepare("DELETE FROM admin WHERE usuario = ?");
    $stmt->bind_param("s", $usuario_eliminar);
    if ($stmt->execute()) {
        $mensaje = "✅ Usuario eliminado correctamente";
    }
    $stmt->close();
}

// ====================== ACTUALIZAR USUARIO ======================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['actualizar'])) {
    $usuario_actual = $_POST['usuario_actual'];
    $nuevo_usuario = trim($_POST['usuario']);
    $nueva_contrasena = trim($_POST['contrasena']);
    $hora_e = $_POST['hora_e'];
    $hora_s = $_POST['hora_s'];

    $stmt = $conn->prepare("UPDATE admin SET usuario = ?, contrasena = ?, hora_e = ?, hora_s = ? WHERE usuario = ?");
    $stmt->bind_param("sssss", $nuevo_usuario, $nueva_contrasena, $hora_e, $hora_s, $usuario_actual);
    
    if ($stmt->execute()) {
        $mensaje = "✅ Usuario actualizado correctamente";
    } else {
        $mensaje = "❌ Error al actualizar el usuario";
    }
    $stmt->close();
}

// Consulta de todos los usuarios
$result = $conn->query("SELECT * FROM admin");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Empleados - Farmacia CECyTEM</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #00b894;
      --secondary: #0984e3;
      --dark: #2d3436;
    }
    body {
      font-family: 'Montserrat', sans-serif;
      background: #f8f9fa;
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
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .logo { font-size: 1.6rem; font-weight: 700; color: var(--primary); }
    .logo span { color: var(--secondary); }

    .container {
      max-width: 1200px;
      margin: 90px auto 40px;
      padding: 20px;
    }
    h1 { text-align: center; color: var(--dark); margin-bottom: 30px; }

    .form-registro {
      background: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      margin-bottom: 40px;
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

    .btn-accion {
      padding: 8px 15px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      color: white;
      text-decoration: none;
      display: inline-block;
      margin: 3px;
    }
    .btn-editar { background: #f39c12; }
    .btn-eliminar { background: #e74c3c; }

    .modal {
      display: none;
      position: fixed;
      z-index: 2000;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.6);
    }
    .modal-content {
      background: white;
      margin: 5% auto;
      padding: 25px;
      width: 90%;
      max-width: 450px;
      border-radius: 12px;
    }
    .mensaje {
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 20px;
      text-align: center;
    }
  </style>
</head>
<body>
  <nav>
    <div class="nav-container">
      <div class="logo">🧪 Farmacia Académica <span>CECyTEM</span></div>
      <div>
        <a href="administrando.html" class="btn-accion" style="background:var(--primary);">← Volver al Panel</a>
        <a href="inicio.html" class="btn-accion" style="background:#e74c3c;">Cerrar Sesión</a>
      </div>
    </div>
  </nav>

  <div class="container">
    <h1>Gestión de Empleados / Administradores</h1>

    <?php if (!empty($mensaje)): ?>
      <div class="mensaje" style="background: #d4edda; color: #155724;"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <!-- Formulario Registrar -->
    <div class="form-registro">
      <h2>Registrar Nuevo Usuario</h2>
      <form method="POST">
        <input type="text" name="nuevo_usuario" placeholder="Usuario" required style="padding:10px; width:45%; margin-right:10px;">
        <input type="text" name="nueva_contrasena" placeholder="Contraseña" required style="padding:10px; width:45%;">
        <button type="submit" name="registrar" style="padding:10px 25px; background:#0984e3; color:white; border:none; border-radius:8px; margin-top:10px;">Registrar Usuario</button>
      </form>
    </div>

    <!-- Tabla -->
    <table>
      <tr>
        <th>Usuario</th>
        <th>Contraseña</th>
        <th>Hora Entrada</th>
        <th>Hora Salida</th>
        <th>Acciones</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['usuario']); ?></td>
        <td><?php echo htmlspecialchars($row['contrasena']); ?></td>
        <td><?php echo $row['hora_e'] ?? '—'; ?></td>
        <td><?php echo $row['hora_s'] ?? '—'; ?></td>
        <td>
          <button onclick="editarUsuario('<?php echo htmlspecialchars($row['usuario']); ?>', '<?php echo htmlspecialchars($row['contrasena']); ?>', '<?php echo $row['hora_e']; ?>', '<?php echo $row['hora_s']; ?>')" 
                  class="btn-accion btn-editar">✏️ Modificar</button>
          <a href="?eliminar=<?php echo urlencode($row['usuario']); ?>" 
             class="btn-accion btn-eliminar"
             onclick="return confirm('¿Estás seguro de eliminar este usuario?');">
             🗑️ Eliminar
          </a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <!-- Modal para Modificar -->
  <div id="modalEditar" class="modal">
    <div class="modal-content">
      <h2>Editar Usuario</h2>
      <form method="POST">
        <input type="hidden" name="usuario_actual" id="usuario_actual">
        
        <label>Usuario:</label>
        <input type="text" name="usuario" id="edit_usuario" required style="width:100%; padding:10px; margin:8px 0;"><br>
        
        <label>Contraseña:</label>
        <input type="text" name="contrasena" id="edit_contrasena" required style="width:100%; padding:10px; margin:8px 0;"><br><br>
        
        <label>Hora de Entrada:</label>
        <input type="date" name="hora_e" id="edit_hora_e" style="width:100%; padding:10px; margin:8px 0;"><br><br>
        
        <label>Hora de Salida:</label>
        <input type="date" name="hora_s" id="edit_hora_s" style="width:100%; padding:10px; margin:8px 0;"><br><br>
        
        <button type="submit" name="actualizar" style="background:var(--primary); color:white; padding:12px 20px;">Guardar Cambios</button>
        <button type="button" onclick="cerrarModal()" style="background:#999; color:white; padding:12px 20px;">Cancelar</button>
      </form>
    </div>
  </div>

  <script>
    function editarUsuario(usuario, contrasena, hora_e, hora_s) {
      document.getElementById('usuario_actual').value = usuario;
      document.getElementById('edit_usuario').value = usuario;
      document.getElementById('edit_contrasena').value = contrasena;
      document.getElementById('edit_hora_e').value = hora_e || '';
      document.getElementById('edit_hora_s').value = hora_s || '';
      document.getElementById('modalEditar').style.display = 'block';
    }

    function cerrarModal() {
      document.getElementById('modalEditar').style.display = 'none';
    }
  </script>
</body>
</html>
<?php $conn->close(); ?>