<?php
// CONTROLADOR de doctores: las acciones se llaman con AJAX y responden en JSON
class DoctorController {
    private $modelo;

    public function __construct() {
        $this->modelo = new Doctor();
    }

    public function listar() {
        require "frontend/views/doctores/listar.php";
    }

    public function datos() {
        $this->responder($this->modelo->listar());
    }

    public function obtener() {
        $this->responder($this->modelo->buscarPorId($_GET['id']));
    }

    public function guardar() {
        $id = $_POST['id'];
        $nombre = trim($_POST['nombre']);
        $apellido = trim($_POST['apellido']);
        $especialidad = trim($_POST['especialidad']);
        $telefono = trim($_POST['telefono']);

        if ($nombre == "" || $apellido == "" || $especialidad == "" || $telefono == "") {
            $this->responder(["ok" => false, "mensaje" => "Todos los campos son obligatorios"]);
            return;
        }

        if (!$this->soloTexto($nombre) || !$this->soloTexto($apellido) || !$this->soloTexto($especialidad)) {
            $this->responder(["ok" => false, "mensaje" => "El nombre, el apellido y la especialidad solo pueden contener letras"]);
            return;
        }

        if (!preg_match("/^[0-9]+$/", $telefono)) {
            $this->responder(["ok" => false, "mensaje" => "El telefono solo puede contener numeros"]);
            return;
        }

        if ($id == "") {
            $this->modelo->insertar($nombre, $apellido, $especialidad, $telefono);
            $this->responder(["ok" => true, "mensaje" => "Doctor registrado correctamente"]);
        } else {
            $this->modelo->actualizar($id, $nombre, $apellido, $especialidad, $telefono);
            $this->responder(["ok" => true, "mensaje" => "Doctor actualizado correctamente"]);
        }
    }

    public function eliminar() {
        try {
            $this->modelo->eliminar($_POST['id']);
            $this->responder(["ok" => true, "mensaje" => "Doctor eliminado"]);
        } catch (PDOException $e) {
            // La llave foranea no deja borrar un doctor que tiene citas
            $this->responder(["ok" => false, "mensaje" => "No se puede eliminar, el doctor tiene citas"]);
        }
    }

    private function soloTexto($texto) {
        return preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ ]+$/u", $texto);
    }

    private function responder($datos) {
        header("Content-Type: application/json");
        echo json_encode($datos);
    }
}
?>
