function mostrarMensaje(texto, ok) {
    var clase = ok ? "exito" : "error";
    $("#mensaje").html("<p class='alerta " + clase + "'>" + texto + "</p>");
    setTimeout(function () {
        $("#mensaje").html("");
    }, 4000);
}

// Borra al instante lo que no sea letra (clase "soloTexto") o lo que no sea numero (clase "soloNumeros")
$(document).on("input", ".soloTexto", function () {
    var texto = $(this).val();
    var limpio = texto.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ ]/g, "");
    if (texto != limpio) {
        $(this).val(limpio);
    }
});

$(document).on("input", ".soloNumeros", function () {
    var texto = $(this).val();
    var limpio = texto.replace(/[^0-9]/g, "");
    if (texto != limpio) {
        $(this).val(limpio);
    }
});

function errorServidor() {
    mostrarMensaje("Error de comunicacion con el servidor", false);
}
