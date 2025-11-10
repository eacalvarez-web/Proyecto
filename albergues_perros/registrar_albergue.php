<?php include 'menu.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registrar Albergue</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="content">
    <h1>🏠 Registrar Nuevo Albergue</h1>
    <form action="#" method="post">
        <input type="text" name="nombre" placeholder="Nombre del Albergue" required>
        <input type="text" name="ubicacion" placeholder="Ubicación" required>
        <input type="number" name="capacidad" placeholder="Capacidad de Perros" required>
        <textarea name="descripcion" placeholder="Descripción del albergue"></textarea>
        <button type="submit">Guardar Albergue</button>
    </form>
</div>
</body>
</html>