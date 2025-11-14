<?php
session_start();
include "db.php";
if(!isset($_SESSION['user'])) header("Location: index.php");
$user = $_SESSION['user'];
$rol = $user['rol_id']; $user_id = $user['id'];

if($rol == 1) {
  $res = $conexion->query("SELECT t.*, u.nombre as asignado FROM tareas t JOIN usuarios u ON t.usuario_id = u.id");
} else {
  $res = $conexion->query("SELECT t.*, u.nombre as asignado FROM tareas t JOIN usuarios u ON t.usuario_id = u.id WHERE t.usuario_id = $user_id");
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tareas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h3>Lista de tareas</h3>
    <a href="crear_tarea.php" class="btn btn-success mb-3">Nueva tarea</a>
    <table class="table table-bordered">
      <tr><th>Título</th><th>Descripción</th><th>Estado</th><th>Asignado</th><th>Acciones</th></tr>
      <?php while($t = $res->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($t['titulo']) ?></td>
        <td><?= htmlspecialchars($t['descripcion']) ?></td>
        <td><?= htmlspecialchars($t['estado']) ?></td>
        <td><?= htmlspecialchars($t['asignado']) ?></td>
        <td>
          <a href="editar_tarea.php?id=<?= $t['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
          <?php if($rol==1 || $rol==2): ?>
            <a href="eliminar_tarea.php?id=<?= $t['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Eliminar?')">Eliminar</a>
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
    <a href="dashboard.php">Volver</a>
  </div>
</body>
</html>
