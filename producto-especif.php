<?php
session_start();
?>
<?php
    $conexion=mysqli_connect('localhost','root','','maracuchos_tienda');

    $productoSeleccionado = isset($_GET['producto']) ? mysqli_real_escape_string($conexion, $_GET['producto']) : '';

    $sql = "SELECT * FROM productos_escolar
    WHERE visible = 'Visible' 
    UNION ALL 
    SELECT * FROM productos_juguetes
    WHERE visible = 'Visible' 
    UNION ALL 
    SELECT * FROM productos_oficina
    WHERE visible = 'Visible' 
    UNION ALL 
    SELECT * FROM productos_papeleria
    WHERE visible = 'Visible' 
    UNION ALL 
    SELECT * FROM productos_tecnologia
    WHERE visible = 'Visible'";


    $productos=mysqli_query($conexion, $sql);

$marcas = [];
if ($productoSeleccionado) {
    $sqlMarcas = "SELECT DISTINCT marca FROM (
            SELECT producto, marca FROM productos_escolar
            UNION ALL
            SELECT producto, marca FROM productos_juguetes
            UNION ALL
            SELECT producto, marca FROM productos_oficina
            UNION ALL
            SELECT producto, marca FROM productos_papeleria
            UNION ALL
            SELECT producto, marca FROM productos_tecnologia
        ) AS todos
        WHERE producto = '$productoSeleccionado'
    ";
    $resMarcas = mysqli_query($conexion, $sqlMarcas);
    while ($row = mysqli_fetch_assoc($resMarcas)) {
        $marcas[] = $row['marca'];
    }

$sqlConv = "SELECT * FROM conversion";
$resConv = mysqli_query($conexion, $sqlConv);
$conversiones = [];
while ($row = mysqli_fetch_assoc($resConv)) {
    $conversiones[$row['conver_de']][$row['conver_a']] = $row['valor'];
}
$cop_a_usd = 1 / $conversiones['USD']['COP']; // invertir
$cop_a_bs  = $conversiones['COP']['BsS'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Catálogo - <?= htmlspecialchars($productoSeleccionado ?: 'Productos') ?></title>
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
      font-family: Arial, sans-serif;
      /*background-color: #f6f6f6;*/
      margin: 0;
      color: #333;
    }

    header {
      background-color: #fff;
      padding: 20px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }

    header h1 {
      margin: 0;
      font-weight: 700;
      color: #0077cc;
    }

    .container {
      max-width: 1050px;
      margin: 20px auto;
      gap: 20px;
    }

    aside.filters {
      flex: 0 0 260px;
      background: #fff;
      padding: 15px;
      border-radius: 8px;
      box-shadow: 0 0 6px rgba(0,0,0,0.05);
      height: fit-content;
    }

    aside.filters h2 {
      margin-top: 0;
      margin-bottom: 15px;
      font-size: 20px;
      border-bottom: 2px solid #0077cc;
      padding-bottom: 6px;
      font-weight: 700;
      color: #0077cc;
    }

    .filter-group {
      margin-bottom: 20px;
    }

    .filter-group label {
      font-weight: 600;
      display: block;
      margin-bottom: 8px;
    }

    .filter-group input[type="number"],
    .filter-group select {
      width: 100%;
      padding: 7px 10px;
      font-size: 14px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .filter-group input[type="checkbox"] {
      margin-right: 8px;
      vertical-align: middle;
    }

    .product-list{
    display:grid;
    grid-template-columns:repeat(4, 220px);
    justify-content:center;
    gap:35px;
    }

    .product-link {
      text-decoration: none;
      color: inherit;
      display: flex;
      flex-direction: column;
      align-items: center;
      background-color: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding:10px;
      width:220px;
      margin:auto;
      transition: box-shadow 0.2s ease;
      cursor: pointer;
    }

    .product-link:hover {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      background-color: #fefefe;
    }

    .product-link img {
      width:120px;
      height:120px;
      object-fit:contain;
      border-radius: 4px;
      flex-shrink: 0;
    }

    .product-details {
      margin-left: 0;
      width: 100%;
      text-align: center;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .product-title {
      font-size: 16px;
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
      font-size: 18px;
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

      aside.filters {
        width: 100%;
        margin-bottom: 20px;
      }
      
      .product-list {
        grid-template-columns: 1fr;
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

<!-- <div class="container">
  <aside class="filters">
    <h2>Filtros</h2>

    <div class="filter-group">
      <label for="min-price">Precio mínimo</label>
      <input type="number" id="min-price" placeholder="0" min="0" />
    
      <label for="max-price">Precio máximo</label>
      <input type="number" id="max-price" placeholder="9999999" min="0" />

  <a href="#" class="product-link" 
   data-cop="<?= $precioCOP ?>"
   data-usd="<?= $precioUSD ?>"
   data-bs="<?= $precioBS ?>">

    <div class="filter-group">
        <label for="currency">Moneda</label>
        <select id="currency">
          <option value="COP">COP</option>
          <option value="USD">USD</option>
          <option value="BS">BsS</option>
        </select>
      </div>
    </div>

    <?php if (!empty($marcas)): ?>
    <div class="filter-group">
      <label for="brand-filter">Marca</label>
      <select id="brand-filter">
        <option value="">Todas</option>
        <?php foreach ($marcas as $marca): ?>
          <option value="<?= htmlspecialchars($marca) ?>"><?= htmlspecialchars($marca) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>

  </aside> -->

<div class="container">
  <section class="product-list" id="product-list">
    
    <?php foreach ($productos as $producto): 
      $minPrecio = (int)str_replace('.', '', $producto['precio']);
      $maxPrecio = (int)str_replace('.', '', $producto['precio']);
      $precioCOP = $minPrecio;
      $precioUSD = $precioCOP * $cop_a_usd;
      $precioBS  = $precioCOP * $cop_a_bs;

      if ($productoSeleccionado && $producto['producto'] !== $productoSeleccionado) continue;
      
      $imagen = htmlspecialchars(str_replace('\\', '/', $producto['imagen']));
      ?>
      <a href="#" class="product-link" 
         data-min-price="<?= $minPrecio ?>" 
         data-max-price="<?= $maxPrecio ?>"
         data-category="<?= htmlspecialchars($producto['producto']) ?>"
         data-brand="<?= htmlspecialchars($producto['marca']) ?>">
        <img src="<?= $imagen ?>" alt="<?= htmlspecialchars($producto['espcf_prodct']) ?>" />
        <div class="product-details">
          <div class="product-title"><?= htmlspecialchars($producto['espcf_prodct']) ?></div>
          <div class="product-price">
          COP: $<?= number_format($precioCOP, 0, ',', '.') ?><br>
          USD: $<?= number_format($precioUSD, 2, ',', '.') ?><br>
          BsS: <?= number_format($precioBS, 2, ',', '.') ?>
          </div>
          <div class="product-brand" hidden>Marca: <?= htmlspecialchars($producto['marca']) ?></div>
        </div>
      </a>
    <?php endforeach; ?>

  </section>
</div>
</div>

<div class="pagination" hidden>
  <button id="prevBtn" hidden>Anterior</button>
  <button id="nextBtn" hidden>Siguiente</button>
</div>

<script>
  const minPriceInput = document.getElementById('min-price');
  const maxPriceInput = document.getElementById('max-price');
  const brandFilter = document.getElementById('brand-filter');
  const allProducts = Array.from(document.querySelectorAll('.product-link'));
  const productsContainer = document.getElementById('product-list');

  const productsPerPage = 20;
  let currentPage = 1;

  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');

  function getCategoryFromHash() {
    return window.location.hash ? window.location.hash.substring(1).toLowerCase() : null;
  }

  function getFilteredProducts() {
    const minPrice = parseInt(minPriceInput.value) || 0;
    const maxPrice = parseInt(maxPriceInput.value) || Infinity;
    const selectedBrand = brandFilter ? brandFilter.value.toLowerCase() : '';
    const categoryFilter = getCategoryFromHash();

    return allProducts.filter(product => {
      const prodMin = parseInt(product.dataset.minPrice);
      const prodMax = parseInt(product.dataset.maxPrice);
      const brand = product.dataset.brand.toLowerCase();
      const prodCategory = product.dataset.category.toLowerCase();

      const priceMatch = prodMin >= minPrice && prodMax <= maxPrice;
      const brandMatch = selectedBrand ? brand === selectedBrand : true;
      const categoryMatch = categoryFilter ? prodCategory === categoryFilter : true;

      return priceMatch && brandMatch && categoryMatch;
    });
  }

  const currencySelect = document.getElementById('currency');

function updatePrices() {
  const currency = currencySelect.value;

  document.querySelectorAll('.product-link').forEach(product => {
    let price = 0;
    let symbol = '';

    if (currency === 'COP') {
      price = product.dataset.cop;
      symbol = '$';
    } else if (currency === 'USD') {
      price = product.dataset.usd;
      symbol = '$';
    } else {
      price = product.dataset.bs;
      symbol = 'BsS';
    }

    product.querySelector('.product-price').innerHTML =
      symbol + ' ' + Number(price).toLocaleString();
  });
}

currencySelect.addEventListener('change', updatePrices);

  function showPage(page) {
    const filteredProducts = getFilteredProducts();
    const totalPages = Math.ceil(filteredProducts.length / productsPerPage);

    if (page < 1) page = 1;
    if (page > totalPages) page = totalPages;

    currentPage = page;

    allProducts.forEach(p => p.style.display = 'none');

    const start = (currentPage - 1) * productsPerPage;
    const end = start + productsPerPage;
    filteredProducts.slice(start, end).forEach(p => p.style.display = 'flex');

    prevBtn.disabled = currentPage === 1;
    nextBtn.disabled = currentPage === totalPages || totalPages === 0;

    const pagination = document.querySelector('.pagination');
    pagination.hidden = totalPages <= 1;
  }

  function filterAndPaginate() {
    showPage(1);
  }

  [minPriceInput, maxPriceInput, brandFilter].forEach(el => {
    if (el) el.addEventListener('input', filterAndPaginate);
  });

  prevBtn.addEventListener('click', () => showPage(currentPage - 1));
  nextBtn.addEventListener('click', () => showPage(currentPage + 1));

  window.addEventListener('hashchange', filterAndPaginate);

  filterAndPaginate();
</script>

</body>
</html>