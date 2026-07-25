<?php
session_start();
?>
<?php
    $conexion=mysqli_connect('localhost','root','','maracuchos_tienda');

    $sql = "SELECT * FROM productos_general";
    $productos=mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Lista de Productos con Filtros</title>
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
      /*background-color: #f6f6f6;*/
      color: #333;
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

    .container {
      display: flex;
      max-width: 1050px;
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

    
    /*.product-list {
      flex: 1;
    }*/
    .product-list {
      flex: 1;
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      column-gap: 20px;
      row-gap: 80px;
    }

    /*.product-link {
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
    }*/

    .product-link {
      display: flex;
      flex-direction: column; /* vertical */
      background-color: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 10px;
      text-align: center;
      height: 100%;
      
    }

    .product-link:hover {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      background-color: #fefefe;
    }

    /*.product-link img {
      width: 150px;
      height: auto;
      border-radius: 4px;
      object-fit: cover;
      flex-shrink: 0;
    }*/
    .product-link img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 6px;
      aspect-ratio: 1 / 1;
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

<div class="container">

  <aside class="sidebar" hidden>
    <h2>Filtros</h2>

    <div class="filter-group" hidden>
      <label for="min-price">Precio mínimo</label>
      <input type="number" id="min-price" placeholder="0" min="0" />

      <label for="max-price">Precio máximo</label>
      <input type="number" id="max-price" placeholder="9999999" min="0" />
    </div>

  </aside>

  <section class="product-list" id="product-list">
    
    <?php foreach ($productos as $producto): 
      $minPrecio = (int)str_replace('.', '', $producto['min-precio']);
      $maxPrecio = (int)str_replace('.', '', $producto['max-precio']);
      $enlace = htmlspecialchars($producto['vinculo']);
      
      $imagen = htmlspecialchars(str_replace('\\', '/', $producto['imagen']));
      ?>
      <a href="producto-especif.php?producto=<?= $enlace ?>" class="product-link" 
         data-min-price="<?= $minPrecio ?>" 
         data-max-price="<?= $maxPrecio ?>"
         data-category="<?= htmlspecialchars($producto['categoria']) ?>">
        <img src="<?= $imagen ?>" alt="<?= htmlspecialchars($producto['producto']) ?>" />
        <div class="product-details">
          <div class="product-title"><?= htmlspecialchars($producto['producto']) ?></div>
          <!-- <div class="product-price">Desde $<?= number_format($minPrecio, 0, ',', '.') ?> hasta $<?= number_format($maxPrecio, 0, ',', '.') ?></div> -->
        </div>
      </a>
    <?php endforeach; ?>

  </section>

</div>

<div class="pagination">
  <button id="prevBtn" disabled>Anterior</button>
  <button id="nextBtn">Siguiente</button>
</div>

<script>
  const minPriceInput = document.getElementById('min-price');
  const maxPriceInput = document.getElementById('max-price');
  const allProducts = Array.from(document.querySelectorAll('.product-link'));
  const productsContainer = document.getElementById('product-list');

  const productsPerPage = 8;
  let currentPage = 1;

  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');

  function getFilteredProducts() {
    const minPrice = parseInt(minPriceInput.value) || 0;
    const maxPrice = parseInt(maxPriceInput.value) || Infinity;

    return allProducts.filter(product => {
      const prodMin = parseInt(product.dataset.minPrice);
      const prodMax = parseInt(product.dataset.maxPrice);

      return prodMin <= maxPrice && prodMax >= minPrice;
    });
  }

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
  }

  function filterAndPaginate() {
    showPage(1);
  }

  minPriceInput.addEventListener('input', filterAndPaginate);
  maxPriceInput.addEventListener('input', filterAndPaginate);

  prevBtn.addEventListener('click', () => {
    showPage(currentPage - 1);
  });

  nextBtn.addEventListener('click', () => {
    showPage(currentPage + 1);
  });

  filterAndPaginate();

function getCategoryFromHash() {
  return window.location.hash ? window.location.hash.substring(1).toLowerCase() : null;
}

function getFilteredProducts() {
  const minPrice = parseInt(minPriceInput.value) || 0;
  const maxPrice = parseInt(maxPriceInput.value) || Infinity;
  const categoryFilter = getCategoryFromHash();

  return allProducts.filter(product => {
    const prodMin = parseInt(product.dataset.minPrice);
    const prodMax = parseInt(product.dataset.maxPrice);
    const prodCategory = product.dataset.category.toLowerCase();

    const priceMatch = prodMin <= maxPrice && prodMax >= minPrice;
    const categoryMatch = categoryFilter ? prodCategory === categoryFilter : true;

    return priceMatch && categoryMatch;
  });
}

window.addEventListener('hashchange', () => {
  filterAndPaginate();
});

filterAndPaginate();

</script>

</body>
</html>