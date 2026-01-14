<?php
// Configuración integrada
$servidor = "localhost";
$usuario = "root";
$clave = "";
$bd = "consultorio_dental";
$coneccion = mysqli_connect($servidor, $usuario, $clave, $bd);

$res = mysqli_query($coneccion, "SELECT * FROM pacientes ORDER BY fecha_cita ASC");

echo "<table border='1'>
        <tr>
            <th>Nombre</th>
            <th>Motivo</th>
            <th>Fecha</th>
        </tr>";

while ($fila = mysqli_fetch_assoc($res)) {
    echo "<tr>
            <td>{$fila['nombre']}</td>
            <td>{$fila['motivo_consulta']}</td>
            <td>{$fila['fecha_cita']}</td>
          </tr>";
}
echo "</table>";
?>