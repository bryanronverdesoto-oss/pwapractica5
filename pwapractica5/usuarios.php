<?php
session_start();
include "db.php";
if(!isset($_SESSION['user'])) header("Location: index.php");
if($_SESSION['user']['rol_id'] != 1) { echo "Acceso denegado"; exit; }

$users = $conexion->query("SELECT u.*, r.rol_nombre FROM usuarios u JOIN roles r ON u.rol_id = r.rol_id");
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Usuarios</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="p-4">
<div class="container">
  <h3>Usuarios</h3>
  <a href="crear_usuario.php" class="btn btn-success mb-3">Crear usuario</a>
  <table class="table table-bordered">
    <tr><th>Nombre</th><th>Email</th><th>Rol</th></tr>
    <?php while($u = $users->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($u['nombre']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['rol_nombre']) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
  <a href="dashboard.php">Volver</a>
</div>
</body></html>
