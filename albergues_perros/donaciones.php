<?php include 'menu.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Donaciones - PetCare</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="content">
    <h1>💰 Donaciones</h1>
    <p>Tu ayuda hace la diferencia. Contribuye para mejorar la vida de cientos de perros rescatados 🐶.</p>

    <div class="dashboard-grid">
        <div class="card">
            <img src="https://images.unsplash.com/photo-1576201836106-db1758fd1c97" alt="donación">
            <h3>Apadrina un perro</h3>
            <p>Con $10 mensuales ayudas a cubrir alimento y atención veterinaria para un perro.</p>
            <button style="background:#00bcd4;color:white;border:none;padding:10px;border-radius:8px;cursor:pointer;">Donar Ahora</button>
        </div>

        <div class="card">
            <img src="https://img.freepik.com/fotos-premium/perro-cachorro-feliz-sonriendo-sobre-fondo-purpura-aislado_77749-593.jpg" alt="donación 2">
            <h3>Apoyo a Albergues</h3>
            <p>Tus aportes permiten mejorar las instalaciones y ofrecer un mejor espacio a los animales.</p>
            <button style="background:#00bcd4;color:white;border:none;padding:10px;border-radius:8px;cursor:pointer;">Donar Ahora</button>
        </div>

        <div class="card">
            <h3>Formulario de Donación</h3>
            <form action="#" method="post">
                <input type="text" name="nombre" placeholder="Tu nombre completo" required>
                <input type="email" name="email" placeholder="Tu correo electrónico" required>
                <input type="number" name="monto" placeholder="Monto en USD" required>
                <textarea name="mensaje" placeholder="Mensaje opcional"></textarea>
                <button type="submit">Enviar Donación</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
