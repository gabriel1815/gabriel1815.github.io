<?php
// 1. Configuración de la conexión
$servidor = "localhost";
$usuario = "root";
$clave = "";
$bd = "consultorio_dental";
$coneccion = mysqli_connect($servidor, $usuario, $clave, $bd);

// 2. Lógica de eliminación (se activa al presionar el botón)
if (isset($_POST['btn_eliminar'])) {
    $id = mysqli_real_escape_string($coneccion, $_POST['id_paciente']);

    if (!empty($id)) {
        $sql = "DELETE FROM pacientes WHERE id=$id";
        
        if (mysqli_query($coneccion, $sql)) {
            echo "<p style='color: green;'>✅ Registro con ID $id eliminado correctamente.</p>";
        } else {
            echo "<p style='color: red;'>❌ Error al eliminar: " . mysqli_error($coneccion) . "</p>";
        }
    } else {
        echo "<p style='color: orange;'>⚠️ Por favor, escribe un ID válido.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Eliminar Paciente</title>
</head>
<body>
    <h2>Cancelar Cita / Eliminar Registro</h2>
    <form method="POST" action="">
        <label for="id_paciente">Escribe el ID del paciente a eliminar:</label><br><br>
        <input type="number" name="id_paciente" placeholder="Ej: 5" required>
        <button type="submit" name="btn_eliminar">Eliminar ahora</button>
    </form>
</body>
</html>