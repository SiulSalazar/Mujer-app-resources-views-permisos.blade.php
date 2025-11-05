<?php
function convertirHora24($hora) {
    // Convertir la hora en formato de 12 horas a 24 horas
    return date("H:i:s", strtotime($hora));
}

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Obtener los datos del formulario
    $nombre = strtoupper($_GET["nombre"]); // Convertir el nombre a mayúsculas
    $hora12 = $_GET["hora"];
    $hora24 = convertirHora24($hora12);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resultados del Formulario</title>
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fff3e6;
    }
    .navbar, footer {
      background-color: #ff5733;
    }
    .navbar-brand, .nav-link, footer p {
      color: #fff !important;
    }
    h1, h2 {
      color: #d9534f;
    }
    p {
      color: #5a5a5a;
    }
    .highlight {
      color: #ff5733;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <!-- Barra de Navegación -->
  <nav class="navbar navbar-expand-lg navbar-dark">
    <a class="navbar-brand" href="#">Nuestra Pizzería</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item">
          <a class="nav-link" href="#">Inicio</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Menú</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Promociones</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Ordena en Línea</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Contacto</a>
        </li>
      </ul>
    </div>
  </nav>

  <!-- Contenido Principal -->
  <div class="container mt-5 mb-5">
    <section class="text-center">
      <h2>Resultados del Formulario</h2>
      <p><span class="highlight">Nombre:</span> <?php echo htmlspecialchars($nombre); ?></p>
      <p><span class="highlight">Hora en formato 24 horas:</span> <?php echo htmlspecialchars($hora24); ?></p>
    </section>
  </div>

  <!-- Footer -->
  <footer class="text-center py-3 fixed-bottom">
    <p>Mi Pizzería – 2022 | Todos los derechos reservados</p>
  </footer>

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.4.3/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
