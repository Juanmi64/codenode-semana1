<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="styles.css" />
        <title>Resultados del Formulario</title>
    </head>
    <body>
        <header>
            <h1>Resultados del Formulario</h1>
        </header>
        <main>
            <section>
                <p>Hola 
                <?php 
                    $nombre = $_POST['nombre']; 
                    echo htmlspecialchars($nombre); 
                ?>.
                Usted tiene
                <?php 
                    $edad = $_POST['edad'];
                    echo htmlspecialchars($edad); 
                ?> años y vive en
                <?php 
                    $ciudad = $_POST['ciudad'];
                    echo htmlspecialchars($ciudad); 
                ?>.
                </p>
            </section>
            <section>
                <?php
                if ($ciudad == "Madrid") {
                    echo "<p>¡Madrid es una ciudad maravillosa!</p>";
                    echo "<img src='img/madrid.jpg' alt='Madrid'>";
                } elseif ($ciudad == "Barcelona") {
                    echo "<p>¡Barcelona tiene una arquitectura impresionante!</p>";
                    echo "<img src='img/barcelona.jpg' alt='Barcelona'>";
                } elseif ($ciudad == "Valencia") {
                    echo "<p>¡Valencia es famosa por su paella!</p>";
                    echo "<img src='img/valencia.jpg' alt='Valencia'>";
                } elseif ($ciudad == "Sevilla") {
                    echo "<p>¡Sevilla tiene una rica historia y cultura!</p>";
                    echo "<img src='img/sevilla.jpg' alt='Sevilla'>";
                } else {
                    echo "<p>¡Murcia es conocida por su huerta y su gastronomía!</p>";
                    echo "<img src='img/murcia.jpg' alt='Murcia'>";
                }
                ?>
            </section>
            <button onclick="window.location.href='index.html'">Volver al formulario</button>
        </main>
        <footer>
            <p>© 2026 Juanmi64. Todos los derechos reservados.</p>
        </footer>
    </body>
</html>

