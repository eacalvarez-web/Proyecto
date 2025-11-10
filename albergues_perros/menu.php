<div class="sidebar" id="sidebar">
  <div class="logo">
    <img src="https://thumbs.dreamstime.com/b/silueta-logo-template-de-la-cara-del-perro-59111603.jpg" alt="perrito feliz">
    <h1 class="logo-text">ShelterBuddy</h1>
</div>
    <ul class="menu">
        <li><a href="index.php">📊 <span>Dashboard</span></a></li>
        <li><a href="registrar_albergue.php">🏠 <span>Registrar Albergue</span></a></li>
        <li><a href="lista_albergues.php">📋 <span>Lista de Albergues</span></a></li>
        <li><a href="donaciones.php">💰 <span>Donaciones</span></a></li>
        <li><a href="contacto.php">📞 <span>Contacto</span></a></li>
    </ul>
</div>

<div class="topbar">
    <button id="toggle-btn" class="toggle-btn">☰</button>
    <h2 class="page-title">Panel de Gestión de Albergues</h2>
</div>

<script>
document.getElementById('toggle-btn').addEventListener('click', function() {
    document.getElementById('sidebar').classList.toggle('collapsed');
});
</script>
