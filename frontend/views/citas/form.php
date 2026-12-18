<form id="formCita">
    <h3 id="tituloForm">Nueva Cita</h3>

    <input type="hidden" name="id" id="id">

    <label>Paciente:</label>
    <select name="paciente_id" id="paciente_id"></select>

    <label>Doctor:</label>
    <select name="doctor_id" id="doctor_id"></select>

    <label>Fecha:</label>
    <input type="date" name="fecha" id="fecha">

    <label>Hora:</label>
    <input type="time" name="hora" id="hora">

    <label>Motivo:</label>
    <textarea name="motivo" id="motivo"></textarea>

    <button type="submit" class="boton">Guardar</button>
    <button type="button" class="boton gris" id="btnCancelar">Cancelar</button>
</form>
