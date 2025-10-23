<?php
header("Content-Type: text/html; charset=utf-8");

// Datos de conexión
$servidor = "mysql-emilianotule.alwaysdata.net";
$usuario = "435553";
$clave = "Vdke2008";
$bd = "emilianotule_bd_colegio";

// Crear conexión
$conn = new mysqli($servidor, $usuario, $clave, $bd);

// Verificar conexión
if ($conn->connect_error) {
    die("<h3>Error de conexión: " . $conn->connect_error . "</h3>");
}

// Consulta SQL
$sql = "SELECT * FROM Personas LIMIT 100";
$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Colegio Emiliano Tule</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to bottom right, #dbeafe, #eff6ff);
            background-attachment: fixed;
        }
        header {
            background-color: #004aad;
            color: white;
            text-align: center;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        h1 {
            margin: 0;
            font-size: 28px;
        }
        main {
            padding: 20px;
        }
        table {
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f3f4f6;
        }
        footer {
            text-align: center;
            padding: 15px;
            color: #555;
            font-size: 14px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<header>
    <h1>Registros de Personas</h1>
</header>

<main>
<?php
if ($resultado && $resultado->num_rows > 0) {
    echo "<table>";
    echo "<tr>";
    while ($campo = $resultado->fetch_field()) {
        echo "<th>" . htmlspecialchars($campo->name) . "</th>";
    }
    echo "</tr>";

    while ($fila = $resultado->fetch_assoc()) {
        echo "<tr>";
        foreach ($fila as $valor) {
            echo "<td>" . htmlspecialchars($valor) . "</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<p style='text-align:center;'>No se encontraron registros en la tabla Personas.</p>";
}

$conn->close();
?>
</main>

<footer>
    <p>© <?php echo date("Y"); ?> Colegio Emiliano Tule — Todos los derechos reservados.</p>
</footer>

</body>
</html>
