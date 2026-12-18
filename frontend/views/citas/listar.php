<?php require "frontend/views/header.php"; ?>

<h1>Citas Medicas</h1>

<div id="mensaje"></div>

<?php require "frontend/views/citas/form.php"; ?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Paciente</th>
            <th>Doctor</th>
            <th>Especialidad</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Motivo</th>
            <th>Opciones</th>
        </tr>
    </thead>
    <tbody id="tablaCitas"></tbody>
</table>

<script src="frontend/js/citas.js"></script>

<?php require "frontend/views/footer.php"; ?>
