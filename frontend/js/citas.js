
$(document).ready(function () {
    cargarPacientes();
    cargarDoctores();
    cargarCitas();

    $("#formCita").submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: "index.php?c=citas&a=guardar",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function (respuesta) {
                mostrarMensaje(respuesta.mensaje, respuesta.ok);
                if (respuesta.ok) {
                    limpiarFormulario();
                    cargarCitas();
                }
            },
            error: errorServidor
        });
    });

    $("#btnCancelar").click(function () {
        limpiarFormulario();
    });

    $("#tablaCitas").on("click", ".btnEditar", function () {
        var id = $(this).data("id");

        $.ajax({
            url: "index.php?c=citas&a=obtener&id=" + id,
            type: "GET",
            dataType: "json",
            success: function (c) {
                $("#id").val(c.cita_id);
                $("#paciente_id").val(c.paciente_id);
                $("#doctor_id").val(c.doctor_id);
                $("#fecha").val(c.fecha);
                $("#hora").val(c.hora.substring(0, 5));
                $("#motivo").val(c.motivo);
                $("#tituloForm").text("Editar Cita");
            },
            error: errorServidor
        });
    });

    $("#tablaCitas").on("click", ".btnEliminar", function () {
        if (!confirm("¿Seguro que desea eliminar la cita?")) {
            return;
        }
        var id = $(this).data("id");

        $.ajax({
            url: "index.php?c=citas&a=eliminar",
            type: "POST",
            data: { id: id },
            dataType: "json",
            success: function (respuesta) {
                mostrarMensaje(respuesta.mensaje, respuesta.ok);
                if (respuesta.ok) {
                    cargarCitas();
                }
            },
            error: errorServidor
        });
    });
});

function cargarCitas() {
    $.ajax({
        url: "index.php?c=citas&a=datos",
        type: "GET",
        dataType: "json",
        success: function (citas) {
            var filas = "";

            $.each(citas, function (i, c) {
                filas += "<tr>";
                filas += "<td>" + c.cita_id + "</td>";
                filas += "<td>" + c.pac_nombre + " " + c.pac_apellido + "</td>";
                filas += "<td>" + c.doc_nombre + " " + c.doc_apellido + "</td>";
                filas += "<td>" + c.especialidad + "</td>";
                filas += "<td>" + c.fecha + "</td>";
                filas += "<td>" + c.hora.substring(0, 5) + "</td>";
                filas += "<td>" + (c.motivo ? c.motivo : "") + "</td>";
                filas += "<td>";
                filas += "<button class='btnEditar' data-id='" + c.cita_id + "'>Editar</button> ";
                filas += "<button class='btnEliminar' data-id='" + c.cita_id + "'>Eliminar</button>";
                filas += "</td>";
                filas += "</tr>";
            });

            if (citas.length == 0) {
                filas = "<tr><td colspan='8'>No hay citas registradas</td></tr>";
            }

            $("#tablaCitas").html(filas);
        },
        error: errorServidor
    });
}

function cargarPacientes() {
    $.getJSON("index.php?c=pacientes&a=datos", function (pacientes) {
        var opciones = "<option value=''>-- Seleccione --</option>";
        $.each(pacientes, function (i, p) {
            opciones += "<option value='" + p.paciente_id + "'>" + p.nombre + " " + p.apellido + "</option>";
        });
        $("#paciente_id").html(opciones);
    });
}

function cargarDoctores() {
    $.getJSON("index.php?c=doctores&a=datos", function (doctores) {
        var opciones = "<option value=''>-- Seleccione --</option>";
        $.each(doctores, function (i, d) {
            opciones += "<option value='" + d.doctor_id + "'>" + d.nombre + " " + d.apellido + " (" + d.especialidad + ")</option>";
        });
        $("#doctor_id").html(opciones);
    });
}

function limpiarFormulario() {
    $("#formCita")[0].reset();
    $("#id").val("");
    $("#tituloForm").text("Nueva Cita");
}
