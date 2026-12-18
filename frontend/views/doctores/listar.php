<?php require "frontend/views/header.php"; ?>

<h1>Doctores</h1>

<div id="mensaje"></div>

<?php require "frontend/views/doctores/form.php"; ?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Especialidad</th>
            <th>Telefono</th>
            <th>Opciones</th>
        </tr>
    </thead>
    <tbody id="tablaDoctores"></tbody>
</table>

<script src="frontend/js/doctores.js"></script>

<?php require "frontend/views/footer.php"; ?>
