<?php
// CONTROLADOR de citas: las acciones se llaman con AJAX y responden en JSON
class CitaController {
    private $modelo;

    public function __construct() {
        $this->modelo = new Cita();
    }

    public function listar() {
        require "frontend/views/citas/listar.php";
    }

    public function datos() {
        $this->responder($this->modelo->listar());
    }

    public function obtener() {
        $this->responder($this->modelo->buscarPorId($_GET['id']));
    }

    public function guardar() {
        $id = $_POST['id'];
        $paciente_id = $_POST['paciente_id'];
        $doctor_id = $_POST['doctor_id'];
        $fecha = $_POST['fecha'];
        $hora = $_POST['hora'];
        $motivo = trim($_POST['motivo']);
        $idCita = ($id == "") ? 0 : $id;

        if ($paciente_id == "" || $doctor_id == "" || $fecha == "" || $hora == "") {
            $this->responder(["ok" => false, "mensaje" => "Debe llenar paciente, doctor, fecha y hora"]);
            return;
        }
        if ($this->modelo->doctorOcupado($doctor_id, $fecha, $hora, $idCita)) {
            $this->responder(["ok" => false, "mensaje" => "El doctor ya tiene una cita en esa fecha y hora"]);
            return;
        }
        if ($this->modelo->pacienteOcupado($paciente_id, $fecha, $hora, $idCita)) {
            $this->responder(["ok" => false, "mensaje" => "El paciente ya tiene una cita en esa fecha y hora"]);
            return;
        }

        if ($id == "") {
            $this->modelo->insertar($paciente_id, $doctor_id, $fecha, $hora, $motivo);
            $this->responder(["ok" => true, "mensaje" => "Cita registrada correctamente"]);
        } else {
            $this->modelo->actualizar($id, $paciente_id, $doctor_id, $fecha, $hora, $motivo);
            $this->responder(["ok" => true, "mensaje" => "Cita actualizada correctamente"]);
        }
    }

    public function eliminar() {
        $this->modelo->eliminar($_POST['id']);
        $this->responder(["ok" => true, "mensaje" => "Cita eliminada"]);
    }

    private function responder($datos) {
        header("Content-Type: application/json");
        echo json_encode($datos);
    }
}
?>
