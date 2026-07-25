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
  <meta charset="UTF-8">
  <title>Historia, Misión y Visión</title>
  <link rel="stylesheet" href="inicio-style.css">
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

<section id="historia" class="historia" style="text-align: center;">
  <h2>Nuestra Historia, Misión y Visión</h2>

  <div class="historia-item" style="text-align: center;">
    <h3>Reseña Histórica</h3>
    <p>En el corazón de San Juan de Colón, Táchira, donde la calidez de su gente se entrelaza con el espíritu emprendedor,<br>
    nació el 9 de marzo del 2007, “Distribuidora de Papelería los Maracuchos C.A”, mejor conocida como Dismarca.
    <br>Fue fundada con la visión y el esfuerzo del señor Esmerio Segundo Petit Hernández, Esta empresa familiar
    <br>se erigió como un Faro de soluciones integrales en el ámbito de la papelería, útiles escolares y de oficina,
    <br>insumos de computación y una diversidad de artículos que pronto la convertirían en un referente local y regional.
    <br><br>
    La génesis de Dismarca se remonta a la tenacidad y el sueño de un hombre, el señor Petit Hernández, quien, con una
    <br>profunda convicción en el potencial de su comunidad y un agudo sentido de las necesidades del mercado, decidió
    <br>emprender este camino empresarial. Desde sus inicios, la empresa se consolido sobre los valores de la familia:
    <br>la dedicación, el compromiso con la calidad y un trato cercano y personalizado hacia sus clientes. Esta filosofía
    <br>influyo en cada aspecto del negocio, desde la selección de los productos hasta la atención al público.
    <br><br>
    <img src="images\principio.jpg" width="470" height="391">
    <br><br>
    Los primeros años de Dismarca estuvieron marcados por un crecimiento constante y una adaptación inteligente a
    <br>las dinámicas del mercado. Lo que comenzó como un pequeño negocio en casa, termino siendo una gran
    <br>distribuidora de productos. Esta diversificación estrategia permitió a la empresa satisfacer las demandas
    <br>de un espectro más amplio de clientes, que incluían estudiantes, profesionales, empresas y particulares. 
    <br><br>
    El carácter familiar de Dismarca jugó un papel crucial en su consolidación. La participación activa de los miembros
    <br>de la familia Petit Hernández en la gestión y operación del negocio, garantizo una coherencia en los valores y
    <br>una atención meticulosa a los detalles. Este compromiso personal se tradujo en relaciones solidas con proveedores y,
    <br>lo más importante, en la fidelización de una clientela que valora la confianza y la calidad del servicio ofrecido. 
    <br><br>
    <img src="images\empleados.jpeg" width="640" height="360">
    <br><br>
    Hoy en día, la Distribuidora de Papelería los Maracuchos C.A “Dismarca” se erige como un testimonio del espíritu emprendedor
    <br>y la perseverancia de una familia. Su historia es un relato de crecimiento sostenido, basado en la calidad de sus productos,
    <br>la calidez de su atención y un profundo sentimiento en la comunidad que la vio nacer, Desde aquel 9 de marzo, el legado
    <br>del señor Esmerio Segundo Petit Hernández continua vivo en cada rincón de Dismarca, impulsando a la empresa hacia
    <br>su futuro prometedor, siempre fiel a sus principios fundacionales y a la confianza depositada por sus clientes.
    <br>Dismarca no es solo una distribuidora de papelería, es una historia de familia, esfuerzo y compromiso con el progreso de San Juan de Colón. 
</p>
  </div><br>

  <div class="historia-item" style="text-align: center;">
    <h3>Misión</h3>
    <p>Nuestra misión principal es satisfacer las necesidades de abastecimiento, de papelería, artículos de oficina,
    <br>artículos escolares, útiles de oficina, para nuestros clientes estableciendo con ellos una buena relación contando
    <br>con un personal debidamente calificado para lograr mantenernos en el mercado.</p>
  </div><br>

  <div class="historia-item" style="text-align: center;">
    <h3>Visión</h3>
    <p>Nuestra visión es ser una empresa con prestigio, con buena estructura administrativa y comercial,<br>
    dándole a nuestros clientes el mejor servicio.
    <br><br>
    <img src="images\atendiendo.jpeg" width="640" height="360">
    </p>
  </div>
</section>

<section id="creditos" class="creditos" style="text-align: center;">
  <h2>Créditos</h2>
  <p>Jorge Hernández, Rubén Mendoza, Alexka Quevedo, Carlos Fereira, Fanny Castro</p>
  <p><strong>La Librería Los Maracuchos</strong> en San Juan de Colón, Táchira</p>
</section>

</body>
</html>