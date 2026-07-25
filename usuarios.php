<?php
session_start();

if(!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin'){
    header("Location: maracuchos-inicio.php");
    exit;
}
?>
<?php
$conexion = mysqli_connect('localhost','root','','maracuchos_tienda');

if(isset($_POST['crear'])){
    $correo = $_POST['correo'];
    $nombre = $_POST['nombre_usuario'];
    $clave = $_POST['clave'];
    $rol = $_POST['rol'];

    mysqli_query($conexion, "INSERT INTO usuarios (correo, nombre_usuario, clave, rol) 
    VALUES ('$correo','$nombre','$clave','$rol')");
}

if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    mysqli_query($conexion, "DELETE FROM usuarios WHERE id_usuario=$id");
}

$usuario_editar = null;

if(isset($_GET['editar'])){
    $id = $_GET['editar'];
    $result = mysqli_query($conexion, "SELECT * FROM usuarios WHERE id_usuario=$id");
    $usuario_editar = mysqli_fetch_assoc($result);
}

if(isset($_POST['actualizar'])){
    $id = $_POST['id_usuario'];
    $correo = $_POST['correo'];
    $nombre = $_POST['nombre_usuario'];
    $clave = $_POST['clave'];
    $rol = $_POST['rol'];

    mysqli_query($conexion, "UPDATE usuarios SET 
        correo='$correo',
        nombre_usuario='$nombre',
        clave='$clave',
        rol='$rol'
        WHERE id_usuario=$id");
}

$usuarios = mysqli_query($conexion, "SELECT * FROM usuarios");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Historia, Misión y Visión</title>
  <link rel="stylesheet" href="inicio-style.css">
  <style>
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

.usuario-sesion{
    position:absolute;
    top:15px;
    right:20px;

    background:rgba(255,255,255,.9);
    padding:8px 15px;
    border-radius:20px;

    font-weight:bold;
    color:#005fb8;

    box-shadow:0 2px 5px rgba(0,0,0,.2);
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

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #4430AD;
      color: white;
    }

    header {
      background-color: #fff;
      padding: 20px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 10;
    }

    header h1 {
      margin: 0;
    }

    .container {
      display: flex;
      max-width: 1200px;
      margin: 20px auto;
      padding: 0 20px;
      gap: 20px;
    }

    .sidebar {
      width: 250px;
      background-color: #fff;
      padding: 15px;
      border: 1px solid #ddd;
      border-radius: 8px;
      height: fit-content;
    }

    .sidebar h2 {
      font-size: 18px;
      margin-top: 0;
      margin-bottom: 15px;
    }

    .filter-group {
      margin-bottom: 20px;
    }

    .filter-group label {
      display: block;
      margin-bottom: 5px;
      font-weight: 600;
    }

    .filter-group input[type="number"] {
      width: 100%;
      padding: 6px 8px;
      margin-bottom: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .filter-group input[type="checkbox"] {
      margin-right: 8px;
    }

    .product-list {
      flex: 1;
    }

    .product-link {
      text-decoration: none;
      color: inherit;
      display: flex;
      background-color: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      margin-bottom: 20px;
      padding: 15px;
      transition: box-shadow 0.2s ease;
      cursor: pointer;
    }

    .product-link:hover {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      background-color: #fefefe;
    }

    .product-link img {
      width: 150px;
      height: auto;
      border-radius: 4px;
      object-fit: cover;
      flex-shrink: 0;
    }

    .product-details {
      margin-left: 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .product-title {
      font-size: 18px;
      font-weight: bold;
      margin-bottom: 10px;
      transition: color 0.2s;
    }

    .product-link:hover .product-title {
      color: #0077cc;
      text-decoration: underline;
    }

    .product-description {
      color: #555;
      margin-bottom: 10px;
    }

    .product-price {
      color: #28a745;
      font-size: 20px;
      font-weight: bold;
    }

    .pagination {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin: 20px 0;
    }

    .pagination button {
      background-color: #0077cc;
      border: none;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .pagination button:disabled {
      background-color: #aaa;
      cursor: default;
    }

    .pagination button:hover:not(:disabled) {
      background-color: #005fa3;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
      }

      .sidebar {
        width: 100%;
        margin-bottom: 20px;
      }

      .product-link {
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .product-link img {
        margin-bottom: 15px;
      }

      .product-details {
        margin-left: 0;
        align-items: center;
      }
    }

body::before,
body::after {
    content: "";
    position: fixed;
    top: 0;
    width: 180px;              /* Ancho de la barra */
    height: 100vh;             /* Toda la altura de la pantalla */
    background-image: url("IMAGES/lateral.png");
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    z-index: -1;
}

body::before {
    left: 0;
}

body::after {
    right: 0;
}

.panel-usuarios {
    background: rgba(255,255,255,0.95); /* Fondo blanco con un poco de transparencia */
    color: #333;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,.3);
    width: 100%;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: white;
}

table th {
    background: #4430AD;
    color: white;
}

table th,
table td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: center;
}

table tr:nth-child(even) {
    background: #f2f2f2;
}

table tr:nth-child(odd) {
    background: white;
}
.btn-editar,
.btn-eliminar{
    color: white;
    text-decoration: none;
    padding: 8px 15px;
    border-radius: 6px;
    font-weight: bold;
    display: inline-block;
    margin: 2px;
    transition: .3s;
}

.btn-editar{
    background: #0077cc;
}

.btn-editar:hover{
    background: #005fa3;
}

.btn-eliminar{
    background: #dc3545;
}

.btn-eliminar:hover{
    background: #b02a37;
}
form button{
    background:#28a745;
    color:white;
    border:none;
    padding:10px 18px;
    border-radius:6px;
    cursor:pointer;
    font-weight:bold;
}

form button:hover{
    background:#218838;
}
  </style>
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
    <a href="categorias prueba.php">Productos</a>
    <a href="historia.php">Nuestra Historia</a>
    <a href="administrativo.php">Zona Administrativa</a>
    <a href="logout.php">Cerrar Sesión</a>
  </nav>

</header>

<div class="container">
    <div class="panel-usuarios">

<h2>Gestión de Usuarios</h2>

<form method="POST">
  <input type="hidden" name="id_usuario" value="<?php echo $usuario_editar['id_usuario'] ?? ''; ?>">

  <input type="email" name="correo" placeholder="Correo" required
    value="<?php echo $usuario_editar['correo'] ?? ''; ?>">

  <input type="text" name="nombre_usuario" placeholder="Usuario" required
    value="<?php echo $usuario_editar['nombre_usuario'] ?? ''; ?>">

  <input type="text" name="clave" placeholder="Clave" required
    value="<?php echo $usuario_editar['clave'] ?? ''; ?>">

  <select name="rol">
    <option value="cliente" <?php if(($usuario_editar['rol'] ?? '')=='cliente') echo 'selected'; ?>>Cliente</option>
    <option value="admin" <?php if(($usuario_editar['rol'] ?? '')=='admin') echo 'selected'; ?>>Admin</option>
  </select>

  <?php if($usuario_editar){ ?>
    <button type="submit" name="actualizar">Actualizar</button>
  <?php } else { ?>
    <button type="submit" name="crear">Crear</button>
  <?php } ?>
</form>

<h3>Lista de usuarios</h3>

<table border="1" cellpadding="10">
  <tr>
    <th>ID</th>
    <th>Correo</th>
    <th>Usuario</th>
    <th>Rol</th>
    <th>Acciones</th>
  </tr>

  <?php while($u = mysqli_fetch_assoc($usuarios)){ ?>
  <tr>
    <td><?php echo $u['id_usuario']; ?></td>
    <td><?php echo $u['correo']; ?></td>
    <td><?php echo $u['nombre_usuario']; ?></td>
    <td><?php echo $u['rol']; ?></td>
    <td>
      <a class="btn-editar" href="?editar=<?php echo $u['id_usuario']; ?>">Editar</a>

<a class="btn-eliminar"
   href="?eliminar=<?php echo $u['id_usuario']; ?>"
   onclick="return confirm('¿Eliminar usuario?')">
   Eliminar
</a>
    </td>
  </tr>
  <?php } ?>

</table>

    </div>
</div>

</body>
</html>