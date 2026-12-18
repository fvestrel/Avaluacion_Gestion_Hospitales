<form id="formDoctor">
    <h3 id="tituloForm">Nuevo Doctor</h3>

    <input type="hidden" name="id" id="id">

    <label>Nombre:</label>
    <input type="text" name="nombre" id="nombre" class="soloTexto">

    <label>Apellido:</label>
    <input type="text" name="apellido" id="apellido" class="soloTexto">

    <label>Especialidad:</label>
    <input type="text" name="especialidad" id="especialidad" class="soloTexto">

    <label>Telefono:</label>
    <input type="text" name="telefono" id="telefono" class="soloNumeros" maxlength="15">

    <button type="submit" class="boton">Guardar</button>
    <button type="button" class="boton gris" id="btnCancelar">Cancelar</button>
</form>
