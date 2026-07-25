<?php
session_start();

if(!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin'){
    header("Location: maracuchos-inicio.php");
    exit;
}
?>
<?php
$conexion = mysqli_connect('localhost','root','','maracuchos_tienda');
$tabla_actual = $_GET['tabla'] ?? 'productos_escolar';

if(isset($_GET['toggle']) && isset($_GET['tabla'])){

    $tabla = $_GET['tabla'];
    $id = (int)$_GET['toggle'];

    $tablasPermitidas = [
        'productos_escolar' => 'id_escolar',
        'productos_tecnologia' => 'id_tecnologia',
        'productos_oficina' => 'id_oficina',
        'productos_papeleria' => 'id_papeleria',
        'productos_juguetes' => 'id_juguetes'
    ];

    if(isset($tablasPermitidas[$tabla])){

        $campoID = $tablasPermitidas[$tabla];

        mysqli_query(
            $conexion,
            "UPDATE $tabla
             SET visible =
             IF(visible='Visible','Oculto','Visible')
             WHERE $campoID = $id"
        );
    }

    header("Location: ?tabla=$tabla");
    exit;
}

$productoEditar = null;

if(isset($_GET['editar']) && isset($_GET['tabla'])){

    $tabla = $_GET['tabla'];
    $id = (int)$_GET['editar'];

    $tablasPermitidas = [
        'productos_escolar' => 'id_escolar',
        'productos_tecnologia' => 'id_tecnologia',
        'productos_oficina' => 'id_oficina',
        'productos_papeleria' => 'id_papeleria',
        'productos_juguetes' => 'id_juguetes'
    ];

    if(isset($tablasPermitidas[$tabla])){

        $campoID = $tablasPermitidas[$tabla];

        $consulta = mysqli_query(
            $conexion,
            "SELECT * FROM $tabla WHERE $campoID = $id"
        );

        $productoEditar = mysqli_fetch_assoc($consulta);
    }
}

if(isset($_POST['actualizar_producto'])){

    $tabla = $_POST['tabla'];
    $id = (int)$_POST['id_producto'];

    $producto = $_POST['producto'];
    $espcf_prodct = $_POST['espcf_prodct'];
    $precio = $_POST['precio'];
    $marca = $_POST['marca'];

    $tablasPermitidas = [
        'productos_escolar' => 'id_escolar',
        'productos_tecnologia' => 'id_tecnologia',
        'productos_oficina' => 'id_oficina',
        'productos_papeleria' => 'id_papeleria',
        'productos_juguetes' => 'id_juguetes'
    ];

    $campoID = $tablasPermitidas[$tabla];

    $sqlImagen = "";

    if(isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0){

        $carpeta = "images/productos/";

        $nombreImagen = time() . "_" .
            basename($_FILES['imagen']['name']);

        $rutaImagen = $carpeta . $nombreImagen;

        move_uploaded_file(
            $_FILES['imagen']['tmp_name'],
            $rutaImagen
        );

        $sqlImagen = ", imagen='$rutaImagen'";
    }

    mysqli_query(
        $conexion,
        "UPDATE $tabla SET
            producto='$producto',
            espcf_prodct='$espcf_prodct',
            precio='$precio',
            marca='$marca'
            $sqlImagen
        WHERE $campoID=$id"
    );

    header("Location: ?tabla=$tabla");
    exit;
}

if(isset($_POST['crear_producto'])){
    $tabla = $_POST['tabla'];
    $producto = $_POST['producto'];
    $espcf_prodct = $_POST['espcf_prodct'];
    $precio = $_POST['precio'];
    $marca = $_POST['marca'];
    $rutaImagen = "";

    if(isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0){
        $carpeta = "images/productos/";
        if(!file_exists($carpeta)){
            mkdir($carpeta,0777,true);
        }
        $nombreImagen = time() . "_" . basename($_FILES['imagen']['name']);
        $rutaImagen = $carpeta . $nombreImagen;
        move_uploaded_file(
            $_FILES['imagen']['tmp_name'],
            $rutaImagen
        );
    }

    if(isset($_POST['actualizar_producto'])){

    $tabla = $_POST['tabla'];
    $id = (int)$_POST['id_producto'];

    $producto = $_POST['producto'];
    $espcf_prodct = $_POST['espcf_prodct'];
    $precio = $_POST['precio'];
    $marca = $_POST['marca'];

    $tablasPermitidas = [
        'productos_escolar' => 'id_escolar',
        'productos_tecnologia' => 'id_tecnologia',
        'productos_oficina' => 'id_oficina',
        'productos_papeleria' => 'id_papeleria',
        'productos_juguetes' => 'id_juguetes'
    ];

    $campoID = $tablasPermitidas[$tabla];

    $sqlImagen = "";

    if(isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0){

        $carpeta = "images/productos/";

        $nombreImagen = time() . "_" .
            basename($_FILES['imagen']['name']);

        $rutaImagen = $carpeta . $nombreImagen;

        move_uploaded_file(
            $_FILES['imagen']['tmp_name'],
            $rutaImagen
        );

        $sqlImagen = ", imagen='$rutaImagen'";
    }

    header("Location: ?tabla=$tabla");
    exit;
}

    mysqli_query($conexion,"
        INSERT INTO $tabla
        (
            producto,
            espcf_prodct,
            precio,
            marca,
            color,
            tamaño,
            imagen,
            visible
        )
        VALUES
        (
            '$producto',
            '$espcf_prodct',
            '$precio',
            '$marca',
            '',
            '',
            '$rutaImagen',
            'Visible'
        )
    ");
}

if(isset($_GET['eliminar']) && isset($_GET['tabla'])){
    $tabla = $_GET['tabla'];
    $id = $_GET['eliminar'];
    switch($tabla){
        case 'productos_escolar':
            $campoID = 'id_escolar';
        break;
        case 'productos_tecnologia':
            $campoID = 'id_tecnologia';
        break;
        case 'productos_oficina':
            $campoID = 'id_oficina';
        break;
        case 'productos_papeleria':
            $campoID = 'id_papeleria';
        break;
        case 'productos_juguetes':
            $campoID = 'id_juguetes';
        break;
    }

    $tablasPermitidas = [
    'productos_escolar'    => 'id_escolar',
    'productos_tecnologia' => 'id_tecnologia',
    'productos_oficina'    => 'id_oficina',
    'productos_papeleria'  => 'id_papeleria',
    'productos_juguetes'   => 'id_juguetes'
];

if(isset($tablasPermitidas[$tabla])){
    $campoID = $tablasPermitidas[$tabla];
    $id = (int)$id;
    mysqli_query(
        $conexion,
        "DELETE FROM $tabla WHERE $campoID = $id"
    );
}
}

$productos = mysqli_query(
    $conexion,
    "SELECT * FROM $tabla_actual"
);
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
.panel-admin{
    background: rgba(255,255,255,.96);
    color:#333;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,.25);
    width:100%;
}
.card-admin{
    background:#fff;
    padding:20px;
    border-radius:10px;
    margin-bottom:25px;
    box-shadow:0 3px 10px rgba(0,0,0,.12);
}
input,
select{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #bbb;
    border-radius:6px;
    font-size:15px;
}
button{
    background:#28a745;
    color:white;
    border:none;
    padding:10px 18px;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#1f7d36;
}
table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th{
    background:#4430AD;
    color:white;
}

th,td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

tr:nth-child(even){
    background:#f5f5f5;
}
.btn-editar{
    background:#0077cc;
    color:white;
    padding:7px 14px;
    border-radius:6px;
    text-decoration:none;
}

.btn-editar:hover{
    background:#005fa3;
}

.btn-eliminar{
    background:#dc3545;
    color:white;
    padding:7px 14px;
    border-radius:6px;
    text-decoration:none;
}

.btn-eliminar:hover{
    background:#b02a37;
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
<div class="panel-admin">

<div class="card-admin">
<h2>Gestión de Productos</h2>
<form method="POST" enctype="multipart/form-data">
<?php if($productoEditar){ ?>
<?php
$idEditar = 0;

if($productoEditar){

    switch($tabla_actual){
        case 'productos_escolar':
            $idEditar = $productoEditar['id_escolar'];
        break;

        case 'productos_tecnologia':
            $idEditar = $productoEditar['id_tecnologia'];
        break;

        case 'productos_oficina':
            $idEditar = $productoEditar['id_oficina'];
        break;

        case 'productos_papeleria':
            $idEditar = $productoEditar['id_papeleria'];
        break;

        case 'productos_juguetes':
            $idEditar = $productoEditar['id_juguetes'];
        break;
    }
}
?>

<input type="hidden"
       name="id_producto"
       value="<?php echo $idEditar; ?>">
<?php } ?><label>Tabla destino</label>

<select name="tabla" required>

<option value="productos_escolar"
<?php if($tabla_actual=='productos_escolar') echo 'selected'; ?>>
Escolares
</option>

<option value="productos_tecnologia"
<?php if($tabla_actual=='productos_tecnologia') echo 'selected'; ?>>
Tecnología
</option>

<option value="productos_oficina"
<?php if($tabla_actual=='productos_oficina') echo 'selected'; ?>>
Oficina
</option>

<option value="productos_papeleria"
<?php if($tabla_actual=='productos_papeleria') echo 'selected'; ?>>
Papelería
</option>

<option value="productos_juguetes"
<?php if($tabla_actual=='productos_juguetes') echo 'selected'; ?>>
Juguetes
</option>

</select>
<br><br>

<label>Producto base</label>
<select name="producto" required>

<?php
$productosBase = mysqli_query(
    $conexion,
    "SELECT producto, vinculo
     FROM productos_general
     ORDER BY producto"
);

while($pb = mysqli_fetch_assoc($productosBase)){
?>
<option
value="<?= $pb['vinculo'] ?>"
<?php
if(
    $productoEditar &&
    $productoEditar['producto'] == $pb['vinculo']
){
    echo "selected";
}
?>
>        <?= $pb['producto'] ?>
    </option>
<?php
}
?>

</select>

<br><br>
<input type="text" name="espcf_prodct" placeholder="Nombre específico del producto" value="<?php echo $productoEditar['espcf_prodct'] ?? ''; ?>" required><br><br>
<input type="number" name="precio" placeholder="Precio (en COP)" value="<?php echo $productoEditar['precio'] ?? ''; ?>" required><br><br>
<input type="text" name="marca" placeholder="Marca" value="<?php echo $productoEditar['marca'] ?? ''; ?>" required><br><br>
<label>Imagen</label>
<input type="file" name="imagen" accept="image/*">
<!-- <input type="hidden" name="tabla" value="<?php echo $tabla_actual; ?>"> -->
<br><br>
<?php if($productoEditar){ ?>
<button type="submit" name="actualizar_producto">
Actualizar Producto
</button>
<?php } else { ?>
<button type="submit" name="crear_producto">
Guardar Producto
</button>
<?php } ?>
</form>

</div>

<div class="card-admin">

<h3>Productos registrados</h3>
<form method="GET"><select name="tabla">
<option value="productos_escolar">Escolares</option>
<option value="productos_tecnologia">Tecnología</option>
<option value="productos_oficina">Oficina</option>
<option value="productos_papeleria">Papelería</option>
<option value="productos_juguetes">Juguetes</option></select>
<button type="submit">Mostrar</button></form>
<br><table border="1" cellpadding="10">
<tr>
<th>Imagen</th>
<th>Producto</th>
<th>Nombre</th>
<th>Precio</th>
<th>Marca</th>
<th>Visible</th>
<th>Acción</th>
</tr>

<?php
while($p = mysqli_fetch_assoc($productos)){
    switch($tabla_actual){
        case 'productos_escolar':
            $id = $p['id_escolar'];
        break;
        case 'productos_tecnologia':
            $id = $p['id_tecnologia'];
        break;
        case 'productos_oficina':
            $id = $p['id_oficina'];
        break;
        case 'productos_papeleria':
            $id = $p['id_papeleria'];
        break;
        case 'productos_juguetes':
            $id = $p['id_juguetes'];
        break;
    }
?>

<tr><td><img src="<?php echo $p['imagen']; ?>" width="80"></td><td>
<?php echo $p['producto']; ?></td><td>
<?php echo $p['espcf_prodct']; ?></td><td>
<?php echo $p['precio']; ?></td><td><?php echo $p['marca']; ?></td>

<td align="center">

<input
    type="checkbox"
    <?php echo ($p['visible'] == 'Visible') ? 'checked' : ''; ?>
    onchange="window.location='?tabla=<?php echo $tabla_actual; ?>&toggle=<?php echo $id; ?>'"
>

</td>
<td>
<a class="btn-editar"
href="?tabla=<?php echo $tabla_actual; ?>&editar=<?php echo $id; ?>">
Editar
</a>

<a class="btn-eliminar"
href="?tabla=<?php echo $tabla_actual; ?>&eliminar=<?php echo $id; ?>"
onclick="return confirm('¿Eliminar producto?')">
Eliminar
</a>
</td></tr>
<?php } ?>
</table>

</div> <!-- card-admin -->

</div> <!-- panel-admin -->

</div> <!-- container -->




<table>
</body>
</html>