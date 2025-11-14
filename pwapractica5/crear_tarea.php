<?php
session_start();
include "db.php";
if(!isset($_SESSION['user'])) header("Location: index.php");
$user = $_SESSION['user']; $rol = $user['rol_id'];

if($_POST){
  $titulo = $conexion->real_escape_string($_POST['titulo']);
  $desc = $conexion->real_escape_string($_POST['descripcion']);
  $usuario_id = intval($_POST['usuario_id']);
  $conexion->query("INSERT INTO tareas (titulo, descripcion, usuario_id) VALUES ('$titulo','$desc',$usuario_id)");
  header("Location: tareas.php"); exit;
}

// obtener lista usuarios para asignar
$users = $conexion->query("SELECT id, nombre FROM usuarios");
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Crear tarea</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="p-4">
<div class="container">
  <h3>Nueva tarea</h3>
  <form method="POST">
    <input name="titulo" class="form-control mb-2" placeholder="Título" required>
    <textarea name="descripcion" class="form-control mb-2" placeholder="Descripción"></textarea>
    <select name="usuario_id" class="form-control mb-2" required>
      <?php while($u = $users->fetch_assoc()): ?>
        <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nombre']) ?></option>
      <?php endwhile; ?>
    </select>
    <button class="btn btn-primary">Guardar</button>
  </form>
  <a href="tareas.php" class="btn btn-link mt-2">Volver</a>
</div>
</body></html>
