<?php
session_start();
if(!isset($_SESSION['user'])) header("Location: index.php");
$user = $_SESSION['user'];
$rol = $user['rol_id'];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center">
      <h3>Hola, <?= htmlspecialchars($user['nombre']) ?></h3>
      <div>
        <a href="logout.php" class="btn btn-danger btn-sm">Cerrar sesión</a>
      </div>
    </div>
    <hr>
    <ul>
      <li><a href="tareas.php">Administrar tareas</a></li>
      <?php if($rol==1): ?><li><a href="usuarios.php">Gestión de usuarios</a></li><?php endif; ?>
    </ul>
  </div>
</body>
</html>
