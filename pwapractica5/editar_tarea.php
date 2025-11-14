<?php
session_start();
include "db.php";
if(!isset($_SESSION['user'])) header("Location: index.php");
$id = intval($_GET['id']);
if($_POST){
  $titulo = $conexion->real_escape_string($_POST['titulo']);
  $desc = $conexion->real_escape_string($_POST['descripcion']);
  $estado = $conexion->real_escape_string($_POST['estado']);
  $usuario_id = intval($_POST['usuario_id']);
  $conexion->query("UPDATE tareas SET titulo='$titulo', descripcion='$desc', estado='$estado', usuario_id=$usuario_id WHERE id=$id");
  header("Location: tareas.php"); exit;
}
$res = $conexion->query("SELECT * FROM tareas WHERE id=$id");
$t = $res->fetch_assoc();
$users = $conexion->query("SELECT id, nombre FROM usuarios");
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Editar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="p-4">
<div class="container">
  <h3>Editar tarea</h3>
  <form method="POST">
    <input name="titulo" class="form-control mb-2" value="<?= htmlspecialchars($t['titulo']) ?>" required>
    <textarea name="descripcion" class="form-control mb-2"><?= htmlspecialchars($t['descripcion']) ?></textarea>
    <select name="estado" class="form-control mb-2">
      <option <?= $t['estado']=='Pendiente'?'selected':'' ?>>Pendiente</option>
      <option <?= $t['estado']=='En proceso'?'selected':'' ?>>En proceso</option>
      <option <?= $t['estado']=='Completado'?'selected':'' ?>>Completado</option>
    </select>
    <select name="usuario_id" class="form-control mb-2">
      <?php while($u = $users->fetch_assoc()): ?>
        <option value="<?= $u['id'] ?>" <?= $u['id']==$t['usuario_id']?'selected':'' ?>><?= htmlspecialchars($u['nombre']) ?></option>
      <?php endwhile; ?>
    </select>
    <button class="btn btn-primary">Actualizar</button>
  </form>
  <a href="tareas.php" class="btn btn-link mt-2">Volver</a>
</div>
</body></html>
