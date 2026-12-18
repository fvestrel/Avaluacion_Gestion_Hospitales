<?php
$paginaActual = isset($_GET['c']) ? $_GET['c'] : 'pacientes';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema Hospital</title>
    <link rel="stylesheet" href="frontend/css/estilo.css">
    <script src="frontend/js/jquery-3.7.1.min.js"></script>
    <script src="frontend/js/app.js"></script>
</head>
<body>
    <div class="menu">
        <h2>&#10010; Hospital</h2>
        <a href="index.php?c=pacientes" class="<?php if ($paginaActual == 'pacientes') echo 'activo'; ?>">Pacientes</a>
        <a href="index.php?c=doctores" class="<?php if ($paginaActual == 'doctores') echo 'activo'; ?>">Doctores</a>
        <a href="index.php?c=citas" class="<?php if ($paginaActual == 'citas') echo 'activo'; ?>">Citas</a>
    </div>
    <div class="contenido">
