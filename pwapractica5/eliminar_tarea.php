<?php
session_start();
include "db.php";
if(!isset($_SESSION['user'])) header("Location: index.php");
$id = intval($_GET['id']);
$conexion->query("DELETE FROM tareas WHERE id=$id");
header("Location: tareas.php");
exit;
