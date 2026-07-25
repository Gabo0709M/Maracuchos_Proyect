<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: maracuchos-inicio.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Seleccionar tipo de producto</title>
  <link rel="stylesheet" href="carrusel-cascade.css" />
  <style>
/* ==================== ESTILOS GLOBALES Y BODY ==================== */
body {
  margin: 0;
  padding: 0;
  font-family: 'Arial', sans-serif;
  color: white;
  background-color: #4430AD;
  background-image: url("IMAGES/turquesa.png");
  background-repeat: no-repeat;
  background-position: left bottom;
  background-size: 120vw auto;
  background-attachment: scroll;
}

* {
  box-sizing: border-box;
  scrollbar-color: transparent transparent;
  scrollbar-width: 0px;
}

*::-webkit-scrollbar {
  width: 0;
}

/* Contenedor para limitar el ancho del contenido del cuerpo sin afectar al header */
.main-wrapper {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px 1.25rem;
}

/* ==================== ESTILO DEL HEADER NUEVO (CORREGIDO) ==================== */
.header {
  position: relative;
  width: 100%;
  height: 180px;
  background: url('IMAGES/header-logo.png') no-repeat center/cover; /* Tu nueva imagen */
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  color: white;
  border-bottom: 3px solid white;
  margin: 0;
  padding: 0;
}

.header .logo-fondo h1 {
  background-color: #0077cc;
  color: white;
  border: 2px solid #fff;
  display: inline-block;
  padding: 10px 20px;
  border-radius: 5px;
  text-align: center;
  font-weight: bold;
}

.usuario-sesion {
  position: absolute;
  top: 15px;
  right: 20px;
  background: rgba(255,255,255,0.9);
  padding: 8px 15px;
  border-radius: 20px;
  font-weight: bold;
  color: #005fb8;
  box-shadow: 0 2px 5px rgba(0,0,0,.2);
}

.menu {
  margin-top: 10px;
}

.menu a {
  margin: 0 10px;
  text-decoration: none;
  color: #0077cc;
  font-weight: bold;
  border: 2px solid #0077cc;
  padding: 5px 12px;
  border-radius: 8px;
  transition: 0.3s;
  background: white;
}

.menu a:hover {
  background-color: #0077cc;
  color: white;
  cursor: pointer;
}

/* ==================== PRODUCTOS Y GRID ==================== */
main.products {
  display: grid;
  grid-template-columns: repeat(3, minmax(180px, 1fr));
  gap: 30px;
  justify-items: center;
  margin-top: 30px;
}

.product-card {
  width: 200px;
  height: 200px;
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 0 6px rgba(0,0,0,0.05);
  overflow: hidden;
  cursor: pointer;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  transition: box-shadow 0.3s ease, transform 0.2s ease;
  text-align: center;
}

.product-card:hover {
  box-shadow: 0 6px 18px rgba(0,0,0,0.15);
  transform: scale(1.03);
}

.product-image {
  width: 100%;
  height: 120px;
  object-fit: contain;
  margin-bottom: 10px;
}

.product-title {
  font-weight: 700;
  font-size: 16px;
  color: #0077cc;
  user-select: none;
}

.carousel {
  position: relative;
  width: 100%;
  max-width: 1280px;
  aspect-ratio: 16 / 9;
  margin: 0 auto;
  filter: drop-shadow(0 0 10px #0003);
}

.carousel__viewport {
  position: absolute;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
  display: flex;
  overflow-x: scroll;
  counter-reset: item;
  scroll-behavior: smooth;
  scroll-snap-type: x mandatory;
}

.carousel__slide {
  position: relative;
  flex: 0 0 100%;
  width: 100%;
}

.carousel__slide img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.carousel__snapper {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  scroll-snap-align: center;
}

@media (hover: hover) {
  .carousel__snapper {
    animation-name: tonext, snap;
    animation-timing-function: ease;
    animation-duration: 4s;
    animation-iteration-count: infinite;
  }

  .carousel__slide:last-child .carousel__snapper {
    animation-name: tostart, snap;
  }
}

@media (prefers-reduced-motion: reduce) {
  .carousel__snapper {
    animation-name: none;
  }
}

.carousel:hover .carousel__snapper,
.carousel:focus-within .carousel__snapper {
  animation-name: none;
}

.carousel__navigation {
  position: absolute;
  right: 0;
  bottom: 0;
  left: 0;
  text-align: center;
}

.carousel__navigation-list,
.carousel__navigation-item {
  display: inline-block;
}

.carousel__navigation-button {
  display: inline-block;
  width: 1.5rem;
  height: 1.5rem;
  background-color: #333;
  background-clip: content-box;
  border: 0.25rem solid transparent;
  border-radius: 50%;
  font-size: 0;
  transition: transform 0.1s;
}

/* ==================== FONDOS LATERALES (OPCIONALES) ==================== */
body::before,
body::after {
  content: "";
  position: fixed;
  top: 0;
  width: 180px;
  height: 100vh;
  background-image: url("IMAGES/lateral.png");
  background-repeat: no-repeat;
  background-size: cover;
  background-position: center;
  z-index: -1;
}

body::before { left: 0; }
body::after { right: 0; }

@media (max-width: 768px) {
  body::before, body::after { display: none; } /* Esconder laterales en móviles */
}
  </style>
  <script src="https://kit.fontawesome.com/a42c7896e7.js" crossorigin="anonymous"></script>
</head>
<body>

<header class="header">
  <div class="usuario-sesion">
      <?php echo htmlspecialchars($_SESSION['usuario']); ?>
  </div>

  <div class="logo-fondo">
      <h1>Distribuidora De Papelería Los Maracuchos</h1>
  </div>

  <nav class="menu">
      <a href="maracuchos-inicio.php">Inicio</a>
      <a href="categorias prueba.php">Productos</a>
      <a href="historia.php">Nuestra Historia</a>
      <?php if($_SESSION['rol'] == 'admin'): ?>
          <a href="administrativo.php">Zona Administrativa</a>
      <?php endif; ?>
      <a href="logout.php">Cerrar Sesión</a>
  </nav>
</header>

<div class="main-wrapper">

  <div class="carousel-container">
    <div class="carousel" id="carousel">
        <div class="carousel-item" id="imagen1">
            <img src="images/carrusel/Escolares.jpeg" alt="imagen carrusel">
        </div>
        <div class="carousel-item" id="imagen2">
            <img src="images/carrusel/Juguetes.jpeg" alt="imagen carrusel">
        </div>
        <div class="carousel-item" id="imagen3">
            <img src="images/carrusel/Oficina.jpeg" alt="imagen carrusel">
        </div>
        <div class="carousel-item" id="imagen4">
            <img src="images/carrusel/Papeleria.jpeg" alt="imagen carrusel">
        </div>
        <div class="carousel-item" id="imagen5">
            <img src="images/carrusel/Tecnologia.jpeg" alt="imagen carrusel">
        </div>
    </div>

    <button class="carousel-button carousel-button-prev" id="prevBtn">
        <i class="fa-solid fa-angle-left"></i>
    </button>
    <button class="carousel-button carousel-button-next" id="nextBtn" >
        <i class="fa-solid fa-angle-right"></i>
    </button>
  </div>
  <div class="content-indicators" id="indicators"></div>

  <script src="carrusel-script.js"></script>
  <br><br>

  <main class="products" id="product-list">
      <article class="product-card">
        <a href="productos base.php#oficina">
        <img class="product-image" src="images/productos/escritorio-vasagle.jpeg" alt="Oficina" />
        <div class="product-info">
          <div class="product-title">Oficina</div>
        </div>
        </a>
      </article>

      <article class="product-card">
        <a href="productos base.php#papeleria">
        <img class="product-image" src="images/productos/bloc-caribe.jpeg" alt="Papelería" />
        <div class="product-info">
          <div class="product-title">Papelería</div>
        </div>
        </a>
      </article>

      <article class="product-card">
        <a href="productos base.php#tecnologia">
        <img class="product-image" src="images/productos/laptop-samsung.jpeg" alt="Tecnología" />
        <div class="product-info">
          <div class="product-title">Tecnología</div>
        </div>
        </a>
      </article>

      <article class="product-card">
        <a href="productos base.php#juguetes">
        <img class="product-image" src="images/productos/figura-accion-transformer-hasbro.jpeg" alt="Juguetes" />
        <div class="product-info">
          <div class="product-title">Juguetes</div>
        </div>
        </a>
      </article>
      
      <article class="product-card">
        <a href="productos base.php#escolares">
        <img class="product-image" src="images/productos/morral-primavera.jpeg" alt="Escolares" />
        <div class="product-info">
          <div class="product-title">Escolares</div>
        </div>
        </a>
      </article>
      
      <article class="product-card">
        <a href="productos base.php">
        <img class="product-image" src="images/categ-todos.jpg" alt="Todos" />
        <div class="product-info">
          <div class="product-title">Todos</div>
        </div>
        </a>
      </article>
  </main>

</div> </body>
</html>