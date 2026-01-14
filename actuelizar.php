<?php
// 1. CONFIGURACIÓN DE LA CONEXIÓN
$servidor = "localhost";
$usuario  = "root";
$clave    = "";
$bd       = "consultorio_dental";

$coneccion = mysqli_connect($servidor, $usuario, $clave, $bd);

if (!$coneccion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// 2. LÓGICA DE ACTUALIZACIÓN (UPDATE)
if (isset($_POST["modificar"])) {
    // Validamos que el ID y los campos obligatorios existan
    if (!empty($_POST["id_paciente"]) && !empty($_POST["nombre"])) {
        
        $id     = $_POST["id_paciente"]; // El ID es clave para el WHERE
        $nombre = $_POST["nombre"];
        $tel    = $_POST["telefono"];
        $motivo = $_POST["motivo"];
        $fecha  = $_POST["fecha"];

        // Usamos UPDATE en lugar de INSERT
        // La cláusula WHERE id = ? es vital para no borrar/cambiar toda la tabla
        $sql = "UPDATE pacientes SET nombre=?, telefono=?, motivo_consulta=?, fecha_cita=? WHERE id=?";
        $stmt = $coneccion->prepare($sql);
        
        // "ssssi" -> 4 strings y 1 entero (el ID)
        $stmt->bind_param("ssssi", $nombre, $tel, $motivo, $fecha, $id);

        if ($stmt->execute()) {
            echo "<div class='alert success'>Datos actualizados correctamente.</div>";
        } else {
            echo "Error al actualizar: " . $coneccion->error;
        }
        
        $stmt->close();
    } else {
        echo "Error: El ID del paciente y el nombre son obligatorios.";
    }
}
?>

<form method="post">
    <h3>Modificar Datos del Paciente</h3>
    
    <label>ID del Paciente a modificar:</label>
    <input type="number" name="id_paciente" placeholder="ID del registro" required>
    
    <hr>
    <label>Nuevos Datos:</label>
    <input type="text" name="nombre" placeholder="Nuevo nombre" required>
    <input type="text" name="telefono" placeholder="Nuevo teléfono">
    <input type="text" name="motivo" placeholder="Nuevo motivo">
    <input type="date" name="fecha">
    
    <input type="submit" name="modificar" value="Guardar Cambios">
</form>