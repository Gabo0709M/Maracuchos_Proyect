<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Distribuidora De Papelería Los Maracuchos</title>
  <link rel="stylesheet" href="inicio-style.css">
  <script defer src="inicio-script.js"></script>
</head>
<body>

<header class="header">
<?php if(isset($_SESSION['usuario'])): ?>

<div class="usuario-sesion">
    <?php echo htmlspecialchars($_SESSION['usuario']); ?>
</div>

<?php endif; ?>

  <div class="logo-fondo">
    <h1>Distribuidora De Papelería Los Maracuchos</h1>
  </div>

  <nav class="menu">

<a href="maracuchos-inicio.php">Inicio</a>

<?php if(isset($_SESSION['usuario'])): ?>

<a href="categorias prueba.php">Productos</a>

<a href="historia.php">Nuestra Historia</a>

<?php if($_SESSION['rol'] == 'admin'): ?>
<a href="administrativo.php">Zona Administrativa</a>
<?php endif; ?>

<a href="logout.php">Cerrar Sesión</a>

<?php endif; ?>

</nav>

</header>

<!-- <?php if(isset($_SESSION['usuario'])): ?>

<section
style="
background:white;
margin:20px;
padding:20px;
border-radius:10px;
text-align:center;
">

<h2>
Bienvenido,
<?php echo htmlspecialchars($_SESSION['usuario']); ?>
</h2>

<p>
Rol:
<?php echo htmlspecialchars($_SESSION['rol']); ?>
</p>

</section>

<?php endif; ?> -->

<?php if(!isset($_SESSION['usuario'])): ?>
<section id="registroLogin" class="registro-login">
    <div id="loginContainer">
        <h2 style= "color: black">Login</h2>
        <form method="POST" action="login.php">
          <input type="text" name="usuario" placeholder="Usuario" required>
          <input type="password" id="loginClave" name="clave" required>
          <label style= "color: black"><input type="checkbox" id="verLoginClave"> Ver contraseña</label>
          <button type="submit" class="btn">Ingresar</button>
        </form>
        <?php

if(isset($_SESSION['error_login'])){

    echo "<p style='color:red'>".$_SESSION['error_login']."</p>";

    unset($_SESSION['error_login']);
}
?>
        <p id="mensajeLogin"></p>
        <p id="mostrarRegistro" class="enlace-cambio">¿No tienes cuenta? Regístrate aquí</p>
      </div>
    
      <div id="registroContainer" style="display:none;">
        <h2 style= "color: black">Registro de Usuario</h2>
        <form method="POST" action="registro.php">
            <input type="email" name="correo" placeholder="Correo" required>
          <input type="text" name="usuario" placeholder="Usuario" required>
          <input type="password" id="registroClave" name="clave" required>
          <label style= "color: black"><input type="checkbox" id="verClave"> Ver contraseña</label>
          <button type="submit" class="btn">Registrarse</button>
        </form>
        <p id="mensajeRegistro"></p>
        <p id="mostrarLogin" class="enlace-cambio">¿Ya tienes cuenta? Inicia sesión aquí</p>
      </div>
</section>

<?php endif; ?>
<!-- 

<section id="zonaPrivada" class="zona-privada" style="display:none;">
    <h2>Zona Administrativa</h2>
    <p>Bienvenido Administrador. Aquí puedes gestionar usuarios.</p>
    
    <div id="panelUsuarios">
      <h3>Lista de Usuarios</h3>
      <ul id="listaUsuarios"></ul>
  
      <h3>Creación de Usuarios</h3>
      <input type="text" id="nuevoUsuario" placeholder="Nombre de usuario">
      <input type="password" id="nuevaClave" placeholder="Contraseña">
      <button id="crearUsuario" class="btn">Crear Usuario</button>
    </div>
</section> -->
<?php if(isset($_SESSION['usuario'])): ?>

<section id="conoce" class="conoce" style="text-align: center;">
  <h2><strong>Conócenos</strong></h2>
  <p style="font-size: 20px;">Tenemos como objetivo principal cubrir todas las necesidades de nuestros clientes, brindándoles
  <br>una atención personalizada y ofreciéndoles los mejores precios del mercado.</p>
      <img src="images\pasillo-caja.jpeg" width="640" height="360"/>
  <br><img src="images\pasillo-libretas.jpeg" width="320" height="180"/>
      <img src="images\pasillo-decor.jpeg" width="320" height="180"/>
  <br><img src="images\pasillo-graficos.jpeg" width="320" height="180"/>
      <img src="images\pasillo-juguetes.jpeg" width="320" height="180"/>
</section>

<section id="encuentro" class="encuentro" style="text-align: center;">
  <h2><strong>Encuéntranos</strong></h2>

      <a href="https://maps.app.goo.gl/i1ZuGbCeLY5da9VN8" target="_blank">
      <img src="images\ubic-GMaps.png" width="523" height="287"/> 
      </a><br>
      <img src="images\fachada.jpeg" width="640" height="360"/>
  
  <p style="font-size: 20px;">Entre Carreras 5 y 6 C. 5, San Juan de Colón 5003, Táchira</p>
</section>

<section id="contacta" class="contacta" style="text-align: center;">
  <h2><strong>Contáctanos</strong></h2>
  <a href="https://www.instagram.com/losmaracuchos_ca" target="_blank">
    <img src="images\contacto-insta.png" width="568" height="95"/>
</a>
<a href=#>
    <img src="images\contacto-telf.png" width="408" height="95"/>
</a>
</section>

<section id="creditos" class="creditos" style="text-align: center;">
  <h2>Créditos</h2>
  <p>Jorge Hernández, Rubén Mendoza, Alexka Quevedo, Carlos Fereira, Fanny Castro</p>
  <p><strong>La Librería Los Maracuchos</strong> en San Juan de Colón, Táchira</p>
</section>
<?php endif; ?>

</body>
</html>