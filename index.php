<?php
// Conexión a la base de datos
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'mi_pagina_web';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Consulta para obtener habilidades
$sql = "SELECT nombre FROM habilidades";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mi Página Personal</title>
</head>
<body>

<header>
    <h1>Brayan Flores</h1>
    <h2>Estudiante de Ingeniería en Sistemas</h2>
</header>

<main>
    <section>
        <h3>Sobre mí</h3>
        <p>Soy un estudiante apasionado por la tecnología, el diseño web y la programación. Me gusta aprender nuevas herramientas para crear proyectos innovadores.</p>
        <img src="https://via.placeholder.com/200" alt="Foto de Brayan Flores" />
    </section>

    <section>
        <h3>Habilidades</h3>
        <ul>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<li>" . htmlspecialchars($row['nombre']) . "</li>";
                }
            } else {
                echo "<li>No hay habilidades registradas</li>";
            }
            $conn->close();
            ?>
        </ul>
    </section>

    <section>
        <h3>Contacto</h3>
        <p>Puedes escribirme a mi correo:</p>
        <a href="mailto:brayanflores@example.com">brayanflores@example.com</a>
    </section>
</main>

<footer>
    <p>© 2025 Brayan Flores - Todos los derechos reservados</p>
</footer>

</body>
</html>
