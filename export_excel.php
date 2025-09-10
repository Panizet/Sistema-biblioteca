<?php
require_once "conexion_entregable01.php";

header("Content-type: application/vnd.ms-word");  
header("Content-Disposition: attachment;Filename=libros.doc");

echo "<h2>Lista de Libros</h2>";
echo "<table border='1' cellpadding='5'><tr>
<th>ID</th><th>Título</th><th>Autor</th><th>Precio</th><th>Stock</th><th>Categoría</th></tr>";

$stmt = $pdo->query("SELECT * FROM libros");
while ($libro = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>
        <td>{$libro['Id']}</td>
        <td>".htmlspecialchars($libro['Titulo'])."</td>
        <td>".htmlspecialchars($libro['Autor'])."</td>
        <td>{$libro['Precio']}</td>
        <td>{$libro['Stock']}</td>
        <td>".htmlspecialchars($libro['Categoria'])."</td>
    </tr>";
}
echo "</table>";
