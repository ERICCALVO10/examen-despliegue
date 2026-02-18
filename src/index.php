<?php
include 'config.php';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$sql = "SELECT nombre, horas, curso FROM asignaturas";
$result = $conn->query($sql);

echo "<h1>Asignaturas DAW/DAM</h1>";
echo "<table border='1'><tr><th>Nombre</th><th>Horas</th><th>Curso</th></tr>";
while($row = $result->fetch_assoc()) {
    echo "<tr><td>".$row["nombre"]."</td><td>".$row["horas"]."</td><td>".$row["curso"]."</td></tr>";
}
echo "</table>";
$conn->close();
?>
