# Gestión de Hospitales

Sistema web para gestionar pacientes,doctores y citas médicas, desarrollado en PHP con el patrón **MVC** (Modelo - Vista - Controlador), base de datos MySQL y peticiones AJAX con jQuery.

## Se Utilizo lo siguiente:

- PHP 8
- MySQL / MariaDB (XAMPP)
- PDO para la conexión a la base de datos 
- jQuery 3.7.1
- AJAX con respuestas en formato JSON
- HTML y CSS


## Base de datos

Tablas solicitadas:

- `Pacientes` (paciente_id, nombre, apellido, fecha_nacimiento, telefono)
- `Doctores` (doctor_id, nombre, apellido, especialidad, telefono)

Tabla adicional para las citas médicas, que relaciona un paciente con un doctor:

- `Citas` (cita_id, paciente_id, doctor_id, fecha, hora, motivo) con llaves foráneas hacia `Pacientes` y `Doctores`.


## instalar y ejecutar el proyecto

### 1. Requisitos
- Tener instalado **XAMPP** (Apache y MySQL).

### 2. Copiar el proyecto
Clonar o descargar el repositorio dentro de la carpeta `htdocs` de XAMPP:

```
cd C:\xampp\htdocs
git clone https://github.com/fvestrel/Avaluacion_Gestion_Hospitales.git
```

### 3. Iniciar los servicios
Abrir el panel de control de XAMPP y dar clic en **Start** en **Apache** y en **MySQL**.

### 4. Crear la base de datos
1. Entrar a http://localhost/phpmyadmin
2. Ir a la pestaña **Importar**.
3. Seleccionar el archivo `backend/database/hospital.sql` y dar clic en **Importar** (o **Continuar**).

Esto crea la base de datos `hospital_db` con las tres tablas y algunos datos de prueba.

> Si el usuario `root` de MySQL tiene contraseña, colocarla en la variable `$clave` del archivo `backend/config/Conexion.php`.

### 5. Abrir el sistema
Entrar en el navegador a:

http://localhost/hospital/
