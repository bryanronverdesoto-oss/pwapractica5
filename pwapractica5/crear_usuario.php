<?php
session_start();
include "db.php";
if(!isset($_SESSION['user'])) header("Location: index.php");
if($_SESSION['user']['rol_id'] != 1) { echo "Acceso denegado"; exit; }

if($_POST){
  $nombre = $conexion->real_escape_string($_POST['nombre']);
  $email  = $conexion->real_escape_string($_POST['email']);
  $pass   = $_POST['contraseña'];
  $rol    = intval($_POST['rol_id']);
  $conexion->query("INSERT INTO usuarios (nombre, email, contraseña, rol_id) VALUES ('$nombre','$email','$pass',$rol)");
  header("Location: usuarios.php"); exit;
}
$roles = $conexion->query("SELECT * FROM roles");
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Crear usuario</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="p-4">
<div class="container">
  <h3>Crear usuario</h3>
  <form method="POST">
    <input name="nombre" class="form-control mb-2" placeholder="Nombre" required>
    <input name="email" class="form-control mb-2" placeholder="Email" type="email" required>
    <input name="contraseña" class="form-control mb-2" placeholder="Contraseña" required>
    <select name="rol_id" class="form-control mb-2">
      <?php while($r=$roles->fetch_assoc()): ?>
        <option value="<?= $r['rol_id'] ?>"><?= htmlspecialchars($r['rol_nombre']) ?></option>
      <?php endwhile; ?>
    </select>
    <button class="btn btn-primary">Crear</button>
  </form>
  <a href="usuarios.php" class="btn btn-link mt-2">Volver</a>
</div>
</body></html>
