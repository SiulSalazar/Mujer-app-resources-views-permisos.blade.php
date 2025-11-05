<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bienvenidos a Nuestra Pizzería</title>
  <!-- Enlace a CSS de Bootstrap -->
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
    <!-- Bienvenida -->
    <section class="text-center">
      <h1>¡Bienvenido a Nuestra Pizzería!</h1>
      <p><span class="highlight">¡Donde la pasión por la pizza se convierte en sabor!</span> Ven y descubre nuestras irresistibles pizzas, preparadas con ingredientes frescos y horneadas a la perfección para ofrecerte una experiencia única.</p>
    </section>

    <!-- Servicios -->
    <section class="row mt-5 mb-5">
      <div class="col-md-4 text-center">
        <h2>Nuestras Pizzas</h2>
        <p>Disfruta de una amplia variedad de pizzas, desde las clásicas como la <span class="highlight">Margarita</span> y <span class="highlight">Pepperoni</span>, hasta nuestras exclusivas creaciones gourmet. Todas preparadas con masa artesanal y queso de la mejor calidad.</p>
      </div>
      <div class="col-md-4 text-center">
        <h2>Promociones</h2>
        <p>Aprovecha nuestras promociones diarias y combos especiales para compartir. ¡No te pierdas el <span class="highlight">miércoles de 2x1</span> o los <span class="highlight">viernes de combos familiares!</span></p>
      </div>
      <div class="col-md-4 text-center">
        <h2>Entrega a Domicilio</h2>
        <p>¿Prefieres disfrutar de tu pizza en casa? Ofrecemos servicio de entrega rápida para que disfrutes de tu pizza caliente y recién horneada sin salir de casa. <span class="highlight">Llama ya o pide en línea.</span></p>
      </div>
    </section>

    <!-- Información Extra -->
    <section class="row mt-5 mb-5">
      <div class="col-md-8">
        <h2>Nuestra Historia</h2>
        <p>Desde nuestro inicio en 2010, hemos trabajado con pasión para crear un espacio donde las familias y amigos puedan disfrutar de momentos inolvidables. Nuestra pizzería ha crecido gracias al amor de nuestros clientes, y seguimos innovando para ofrecerte una experiencia gastronómica de primer nivel.</p>
        <p>¡Ven y sé parte de nuestra historia! Nos enorgullece ser una pizzería local, comprometida con la calidad y el servicio.</p>
      </div>
      <div class="col-md-4">
        <h2>Visítanos</h2>
        <p>Nos encontramos en el corazón de la ciudad, fácilmente accesibles para que vengas a disfrutar de nuestras pizzas en un ambiente acogedor. ¡Esperamos tu visita!</p>
        <p><span class="highlight">Dirección:</span> Calle Principal 123, Centro de la Ciudad</p>
      </div>
    </section>
  </div>

  <!-- Footer -->
  <footer class="text-center py-3 fixed-bottom">
    <p>Mi Pizzería – 2022 | Todos los derechos reservados</p>
  </footer>

  <!-- Enlace a JS de Bootstrap -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.4.3/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
