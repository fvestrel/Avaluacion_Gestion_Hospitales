<?php require "frontend/views/header.php"; ?>

<h1>Pacientes</h1>

<div id="mensaje"></div>

<?php require "frontend/views/pacientes/form.php"; ?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Fecha Nacimiento</th>
            <th>Telefono</th>
            <th>Opciones</th>
        </tr>
    </thead>
    <tbody id="tablaPacientes"></tbody>
</table>

<script src="frontend/js/pacientes.js"></script>

<?php require "frontend/views/footer.php"; ?>
