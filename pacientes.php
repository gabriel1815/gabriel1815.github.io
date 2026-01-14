<?php
// 1. CONFIGURACIÓN DE LA CONEXIÓN (Integrada directamente)
$servidor = "localhost";
$usuario  = "root";
$clave    = "";
$bd       = "consultorio_dental";

$coneccion = mysqli_connect($servidor, $usuario, $clave, $bd);

// Verificamos si la conexión falló
if (!$coneccion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// 2. LÓGICA DE REGISTRO
if (isset($_POST["registrar"])) {
    // Validamos que los campos obligatorios no estén vacíos
    if (!empty($_POST["nombre"]) && !empty($_POST["telefono"])) {
        
        $nombre = $_POST["nombre"];
        $tel    = $_POST["telefono"];
        $motivo = $_POST["motivo"];
        $fecha  = $_POST["fecha"];

        // Usamos sentencias preparadas para mayor seguridad
        $stmt = $coneccion->prepare("INSERT INTO pacientes (nombre, telefono, motivo_consulta, fecha_cita) VALUES (?, ?, ?, ?)");
        
        // "ssss" significa que los 4 datos son strings (cadenas de texto)
        $stmt->bind_param("ssss", $nombre, $tel, $motivo, $fecha);

        if ($stmt->execute()) {
            echo "<div class='alert success'>Cita registrada con éxito.</div>";
        } else {
            echo "Error al registrar: " . $coneccion->error;
        }
        
        $stmt->close();
    } else {
        echo "Por favor, rellena los campos de nombre y teléfono.";
    }
}
?>

<form method="post">
    <h3>Registrar Paciente</h3>
    <input type="text" name="nombre" placeholder="Nombre completo" required>
    <input type="text" name="telefono" placeholder="Teléfono" required>
    <input type="text" name="motivo" placeholder="Motivo de consulta">
    <input type="date" name="fecha">
    <input type="submit" name="registrar" value="Registrar Cita">
</form>