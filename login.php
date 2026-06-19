<?php
// Conexión a la base de datos
$host = 'localhost';
$dbname = 'farmacia';
$username = 'root';      // ← Cambia si es necesario
$password = '';          // ← Cambia si es necesario

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $contrasena = trim($_POST['contrasena']);

    if (empty($usuario) || empty($contrasena)) {
        $error = "Por favor ingresa usuario y contraseña";
    } else {
        // Consulta adaptada a tu tabla exacta
        $stmt = $conn->prepare("SELECT usuario FROM admin WHERE usuario = ? AND contrasena = ?");
        $stmt->bind_param("ss", $usuario, $contrasena);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            // Login exitoso
            session_start();
            $_SESSION['admin'] = $usuario;
            
            header("Location: administrando.html");
            exit();
        } else {
            $error = "Usuario o contraseña incorrecta";
        }
        
        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Farmacia Académica CECyTEM</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background: linear-gradient(135deg, #00b894, #0984e3);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
    }

    .login-container {
      background: white;
      padding: 40px 30px;
      border-radius: 15px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    .logo {
      font-size: 2rem;
      margin-bottom: 20px;
      color: #00b894;
    }

    h2 {
      color: #2d3436;
      margin-bottom: 25px;
    }

    input {
      width: 100%;
      padding: 12px 15px;
      margin: 10px 0;
      border: 2px solid #ddd;
      border-radius: 8px;
      font-size: 1rem;
    }

    input:focus {
      border-color: #00b894;
      outline: none;
    }

    .btn {
      background: #0984e3;
      color: white;
      padding: 14px;
      border: none;
      border-radius: 50px;
      width: 100%;
      font-size: 1.1rem;
      font-weight: 600;
      margin-top: 15px;
      cursor: pointer;
    }

    .btn:hover {
      background: #00b894;
    }

    .error {
      color: #e74c3c;
      background: #ffebee;
      padding: 12px;
      border-radius: 8px;
      margin: 15px 0;
    }
  </style>
</head>
<body>

  <div class="login-container">
    <div class="logo">🧪 Farmacia CECyTEM</div>
    <h2>Iniciar Sesión</h2>

    <?php if (!empty($error)): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="text" name="usuario" placeholder="Usuario" required autofocus>
      <input type="password" name="contrasena" placeholder="Contraseña" required>
      <button type="submit" class="btn">Entrar</button>
    </form>
  </div>

</body>
</html>