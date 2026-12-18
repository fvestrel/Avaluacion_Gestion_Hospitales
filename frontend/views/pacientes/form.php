<form id="formPaciente">
    <h3 id="tituloForm">Nuevo Paciente</h3>

    <input type="hidden" name="id" id="id">

    <label>Nombre:</label>
    <input type="text" name="nombre" id="nombre" class="soloTexto">

    <label>Apellido:</label>
    <input type="text" name="apellido" id="apellido" class="soloTexto">

    <label>Fecha de nacimiento:</label>
    <input type="date" name="fecha_nacimiento" id="fecha_nacimiento">

    <label>Telefono:</label>
    <input type="text" name="telefono" id="telefono" class="soloNumeros" maxlength="15">

    <button type="submit" class="boton">Guardar</button>
    <button type="button" class="boton gris" id="btnCancelar">Cancelar</button>
</form>
