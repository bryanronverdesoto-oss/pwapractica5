<?php
session_start();
include "db.php";

if ($_POST) {
    $email = $conexion->real_escape_string($_POST['email']);
    $pass  = $_POST['contraseña'];

    $res = $conexion->query("SELECT * FROM usuarios WHERE email='$email' LIMIT 1");
    if ($res->num_rows) {
        $u = $res->fetch_assoc();
        // Para la práctica usamos comparación simple
        if ($pass === $u['contraseña']) {
            $_SESSION['user'] = $u;
            header("Location: dashboard.php"); exit;
        } else $error = "Contraseña incorrecta";
    } else $error = "Usuario no encontrado";
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container d-flex justify-content-center align-items-center" style="min-height:100vh">
    <div class="card p-4" style="width:360px">
      <h4 class="mb-3 text-center">Iniciar sesión</h4>
      <form method="POST">
        <input type="email" name="email" class="form-control mb-2" placeholder="Correo" required>
        <input type="password" name="contraseña" class="form-control mb-3" placeholder="Contraseña" required>
        <button class="btn btn-primary w-100">Entrar</button>
      </form>
      <?php if(isset($error)) echo "<div class='mt-3 text-danger'>$error</div>"; ?>
    </div>
  </div>
</body>
</html>
