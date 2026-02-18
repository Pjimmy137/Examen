<?php
require 'config.php';

$sql = "SELECT * FROM asignaturas";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Asignaturas DAW/DAM</title>
</head>
<body>
    <h1>Listado de Asignaturas</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Horas</th>
            <th>Curso</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['nombre']}</td>
                        <td>{$row['horas']}</td>
                        <td>{$row['curso']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No hay datos</td></tr>";
        }
        ?>

    </table>
</body>
</html>
