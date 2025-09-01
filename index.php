<!DOCTYPE html>
<html>
<head>
    <title>Sitio Corporativo - Laboratorio</title>
</head>
<body>
    <h1>Bienvenido al Portal Corporativo</h1>
    <p>Este es el sitio institucional de nuestra empresa.</p>
    
    <?php
    echo "<h2>Información del Servidor:</h2>";
    echo "<p>Servidor: " . gethostname() . "</p>";
    echo "<p>Dirección IP: " . $_SERVER['SERVER_ADDR'] . "</p>";
    echo "<p>Software: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
    echo "<p>Hora del servidor: " . date('Y-m-d H:i:s') . "</p>";
    
    // Probando conexión a MySQL
    $link = @mysqli_connect('localhost', 'root', '');
    if (!$link) {
        echo "<p style='color: red;'>MySQL: Error de conexión</p>";
    } else {
        echo "<p style='color: green;'>MySQL: Conexión exitosa</p>";
        mysqli_close($link);
    }
    ?>
    
    <h2>Gestión de Documentos</h2>
    <p><a href="/documentos/">Acceder a documentos compartidos</a></p>
</body>
</html>