
$(document).ready(function () {
    cargarDoctores();

    $("#formDoctor").submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: "index.php?c=doctores&a=guardar",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function (respuesta) {
                mostrarMensaje(respuesta.mensaje, respuesta.ok);
                if (respuesta.ok) {
                    limpiarFormulario();
                    cargarDoctores();
                }
            },
            error: errorServidor
        });
    });

    $("#btnCancelar").click(function () {
        limpiarFormulario();
    });

    $("#tablaDoctores").on("click", ".btnEditar", function () {
        var id = $(this).data("id");

        $.ajax({
            url: "index.php?c=doctores&a=obtener&id=" + id,
            type: "GET",
            dataType: "json",
            success: function (d) {
                $("#id").val(d.doctor_id);
                $("#nombre").val(d.nombre);
                $("#apellido").val(d.apellido);
                $("#especialidad").val(d.especialidad);
                $("#telefono").val(d.telefono);
                $("#tituloForm").text("Editar Doctor");
            },
            error: errorServidor
        });
    });

    $("#tablaDoctores").on("click", ".btnEliminar", function () {
        if (!confirm("¿Seguro que desea eliminar este doctor?")) {
            return;
        }
        var id = $(this).data("id");

        $.ajax({
            url: "index.php?c=doctores&a=eliminar",
            type: "POST",
            data: { id: id },
            dataType: "json",
            success: function (respuesta) {
                mostrarMensaje(respuesta.mensaje, respuesta.ok);
                if (respuesta.ok) {
                    cargarDoctores();
                }
            },
            error: errorServidor
        });
    });
});

function cargarDoctores() {
    $.ajax({
        url: "index.php?c=doctores&a=datos",
        type: "GET",
        dataType: "json",
        success: function (doctores) {
            var filas = "";

            $.each(doctores, function (i, d) {
                filas += "<tr>";
                filas += "<td>" + d.doctor_id + "</td>";
                filas += "<td>" + d.nombre + "</td>";
                filas += "<td>" + d.apellido + "</td>";
                filas += "<td>" + d.especialidad + "</td>";
                filas += "<td>" + d.telefono + "</td>";
                filas += "<td>";
                filas += "<button class='btnEditar' data-id='" + d.doctor_id + "'>Editar</button> ";
                filas += "<button class='btnEliminar' data-id='" + d.doctor_id + "'>Eliminar</button>";
                filas += "</td>";
                filas += "</tr>";
            });

            if (doctores.length == 0) {
                filas = "<tr><td colspan='6'>No hay doctores registrados</td></tr>";
            }

            $("#tablaDoctores").html(filas);
        },
        error: errorServidor
    });
}

function limpiarFormulario() {
    $("#formDoctor")[0].reset();
    $("#id").val("");
    $("#tituloForm").text("Nuevo Doctor");
}
