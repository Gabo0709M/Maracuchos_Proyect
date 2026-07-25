<?php
session_start();

if(!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin'){
    header("Location: maracuchos-inicio.php");
    exit;
}
?>
<?php
$conexion = mysqli_connect('localhost','root','','maracuchos_tienda');

if(isset($_POST['guardar'])){
    $usd_bss = $_POST['usd_bss'];
    $usd_cop = $_POST['usd_cop'];
    $cop_bss = $_POST['cop_bss'];

    mysqli_query($conexion, "UPDATE conversion SET valor='$usd_bss' WHERE conver_de='USD' AND conver_a='BsS'");
    mysqli_query($conexion, "UPDATE conversion SET valor='$usd_cop' WHERE conver_de='USD' AND conver_a='COP'");
    mysqli_query($conexion, "UPDATE conversion SET valor='$cop_bss' WHERE conver_de='COP' AND conver_a='BsS'");
}

$usd_bss = "";
$usd_cop = "";
$cop_bss = "";

$result = mysqli_query($conexion, "SELECT valor FROM conversion WHERE conver_de='USD' AND conver_a='BsS'");
if($row = mysqli_fetch_assoc($result)){
    $usd_bss = $row['valor'];
}
$result = mysqli_query($conexion, "SELECT valor FROM conversion WHERE conver_de='USD' AND conver_a='COP'");
if($row = mysqli_fetch_assoc($result)){
    $usd_cop = $row['valor'];
}
$result = mysqli_query($conexion, "SELECT valor FROM conversion WHERE conver_de='COP' AND conver_a='BsS'");
if($row = mysqli_fetch_assoc($result)){
    $cop_bss = $row['valor'];
}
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
  /*background-image: url('IMAGES/background.jpg');*/
  background-color: #4430AD;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-attachment: fixed;
}

.header {
    position: relative;
    width: 100%;
    height: 180px;
    background: url('IMAGES/header-logo.png') no-repeat center/cover;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: white;
    border-bottom: 3px solid white;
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

<form method="POST">
  <aside class="sidebar">
    <h2 style= "color: black">USD -> BsS</h2>
    <input type="number" name="usd_bss" step="any" value="<?php echo $usd_bss; ?>" min="0" />
  </aside>

  <aside class="sidebar">
    <h2 style= "color: black">USD -> COP</h2>
    <input type="number" name="usd_cop" step="any" value="<?php echo $usd_cop; ?>" min="0" />
  </aside>

  <aside class="sidebar">
    <h2 style= "color: black">COP -> BsS</h2>
    <input type="number" name="cop_bss" step="any" value="<?php echo $cop_bss; ?>" min="0" />
  </aside>

  <button type="submit" name="guardar">Guardar valores</button>
</form>

</div>

</body>
</html>