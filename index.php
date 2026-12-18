<?php
// Archivo principal: decide que controlador y que accion ejecutar

require_once "backend/config/Conexion.php";
require_once "backend/models/Paciente.php";
require_once "backend/models/Doctor.php";
require_once "backend/models/Cita.php";
require_once "backend/controllers/PacienteController.php";
require_once "backend/controllers/DoctorController.php";
require_once "backend/controllers/CitaController.php";

$c = isset($_GET['c']) ? $_GET['c'] : 'pacientes';
$a = isset($_GET['a']) ? $_GET['a'] : 'listar';

switch ($c) {
    case 'pacientes':
        $controlador = new PacienteController();
        break;
    case 'doctores':
        $controlador = new DoctorController();
        break;
    case 'citas':
        $controlador = new CitaController();
        break;
    default:
        die("Pagina no encontrada");
}

if ($a == 'listar' || $a == 'datos' || $a == 'obtener' || $a == 'guardar' || $a == 'eliminar') {
    $controlador->$a();
} else {
    die("Accion no encontrada");
}
?>
