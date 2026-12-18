
$(document).ready(function () {
    cargarPacientes();

    $("#formPaciente").submit(function (e) {
        e.preventDefault(); // evita que el formulario recargue la pagina

        $.ajax({
            url: "index.php?c=pacientes&a=guardar",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function (respuesta) {
                mostrarMensaje(respuesta.mensaje, respuesta.ok);
                if (respuesta.ok) {
                    limpiarFormulario();
                    cargarPacientes();
                }
            },
            error: errorServidor
        });
    });

    $("#btnCancelar").click(function () {
        limpiarFormulario();
    });

    // Se usa .on() porque las filas se crean despues de cargar la pagina.
    $("#tablaPacientes").on("click", ".btnEditar", function () {
        var id = $(this).data("id");

        $.ajax({
            url: "index.php?c=pacientes&a=obtener&id=" + id,
            type: "GET",
            dataType: "json",
            success: function (p) {
                $("#id").val(p.paciente_id);
                $("#nombre").val(p.nombre);
                $("#apellido").val(p.apellido);
                $("#fecha_nacimiento").val(p.fecha_nacimiento);
                $("#telefono").val(p.telefono);
                $("#tituloForm").text("Editar Paciente");
            },
            error: errorServidor
        });
    });

    $("#tablaPacientes").on("click", ".btnEliminar", function () {
        if (!confirm("¿Seguro que desea eliminar este paciente?")) {
            return;
        }
        var id = $(this).data("id");

        $.ajax({
            url: "index.php?c=pacientes&a=eliminar",
            type: "POST",
            data: { id: id },
            dataType: "json",
            success: function (respuesta) {
                mostrarMensaje(respuesta.mensaje, respuesta.ok);
                if (respuesta.ok) {
                    cargarPacientes();
                }
            },
            error: errorServidor
        });
    });
});

function cargarPacientes() {
    $.ajax({
        url: "index.php?c=pacientes&a=datos",
        type: "GET",
        dataType: "json",
        success: function (pacientes) {
            var filas = "";

            $.each(pacientes, function (i, p) {
                filas += "<tr>";
                filas += "<td>" + p.paciente_id + "</td>";
                filas += "<td>" + p.nombre + "</td>";
                filas += "<td>" + p.apellido + "</td>";
                filas += "<td>" + p.fecha_nacimiento + "</td>";
                filas += "<td>" + p.telefono + "</td>";
                filas += "<td>";
                filas += "<button class='btnEditar' data-id='" + p.paciente_id + "'>Editar</button> ";
                filas += "<button class='btnEliminar' data-id='" + p.paciente_id + "'>Eliminar</button>";
                filas += "</td>";
                filas += "</tr>";
            });

            if (pacientes.length == 0) {
                filas = "<tr><td colspan='6'>No hay pacientes registrados</td></tr>";
            }

            $("#tablaPacientes").html(filas);
        },
        error: errorServidor
    });
}

function limpiarFormulario() {
    $("#formPaciente")[0].reset();
    $("#id").val("");
    $("#tituloForm").text("Nuevo Paciente");
}
