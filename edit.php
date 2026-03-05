<?php
session_start();
require_once 'api.php';

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
if (!$id) die("ID no proporcionado o inválido.");

$producto = consumirAPI(API_URL . '/' . $id, 'GET');
if (empty($producto)) die("El producto no existe o la API no responde.");

function obtenerRutaImagen(?string $imgData): string {
    if (empty($imgData) || $imgData === 'WWW') return "https://dummyimage.com/100x100/e2e8f0/475569&text=Sin+Imagen";
    return (strpos($imgData, 'http') === 0) ? $imgData : "https://grupoctic.com/genesis/imagenes/" . $imgData;
}
$imgData = $producto['ImagenesProducto'] ?? '';
$rutaImagenActual = obtenerRutaImagen($imgData);

$categorias = [
    '16' => 'Láminas y Polines', '18' => 'Estructurales', '21' => 'Ángulos',
    '23' => 'Pijas y Tornillería', '29' => 'Bisagras', '30' => 'Perfiles'
];
$catActual = $producto['id_categoria'] ?? '';

// Array con tus opciones de color
$opcionesColor = [
    'N/A', 'Rojo', 'Negro', 'Verde', 'Azul', 'Blanco', 
    'Naranja', 'Amarillo', 'Gris', 'Galvanizado', 'Pintro', 'Zintro'
];
$colorActual = $producto['color'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Admin | Editar Producto</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="d-flex flex-column min-vh-100 bg-slate-100">

    <header class="navbar navbar-dark bg-slate-900 shadow-md sticky-top px-4 py-2">
        <div class="container-fluid justify-content-between">
            <section class="d-flex align-items-center gap-3">
                <button id="btn-admin-menu" class="navbar-toggler d-md-none border-0 shadow-none text-white p-0">
                    <svg width="28" height="28" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path></svg>
                </button>
                <img src="../../ACASALogoAcerosA.png" alt="Logo" style="width: 40px;">
                <h2 class="h5 m-0 fw-bold text-white d-none d-sm-block">Aceros Alonso</h2>
            </section>
            <nav><a href="../Login/CerrarSesion.php"  class="btn btn-danger fw-bold px-4">Cerrar Sesión</a></nav>
        </div>
    </header>

    <aside id="admin-aside" class="bg-slate-900 border-top border-slate-700 d-none d-md-block">
        <div class="container-fluid py-2">
            <ul class="nav flex-column flex-md-row gap-md-3">
                <li class="nav-item"><a href="listado.php" class="nav-link-custom border border-white border-opacity-25">Productos</a></li>
            </ul>
        </div>
    </aside>

    <main class="container-xl py-5 flex-grow-1">
        <h1 class="h3 fw-bold text-slate-800 border-orange-bottom pb-2 d-inline-block mb-4">Editar Detalles del Producto #<?php echo htmlspecialchars($id); ?></h1>

        <div class="card shadow-sm border-0 p-4 bg-white rounded-lg">
            <form action="procesar.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id); ?>">
                <input type="hidden" name="imagen_actual" value="<?php echo htmlspecialchars($imgData); ?>">

                <h2 class="h5 fw-bold text-slate-700 mb-3 border-bottom pb-2">Información Principal</h2>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nombre del Producto *</label>
                        <input name="nombre_producto" type="text" class="form-control" required value="<?php echo htmlspecialchars($producto['nombre_producto'] ?? ''); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Categoría *</label>
                        <select name="id_categoria" class="form-select" required>
                            <option value="">-- Seleccione --</option>
                            <?php foreach ($categorias as $idCat => $nombreCat): ?>
                                <option value="<?php echo $idCat; ?>" <?php echo ($catActual == $idCat) ? 'selected' : ''; ?>><?php echo $nombreCat; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Precio ($)</label>
                        <input name="precio" type="number" step="0.01" class="form-control" value="<?php echo htmlspecialchars($producto['precio'] ?? '0'); ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Actualizar Imagen</label>
                        <input name="ImagenesProducto" type="file" class="form-control" accept="image/*">
                        <div class="mt-2"><img src="<?php echo htmlspecialchars($rutaImagenActual); ?>" style="height: 60px; object-fit: cover;" class="rounded border shadow-sm"></div>
                    </div>
                </div>

                <h2 class="h5 fw-bold text-slate-700 mb-3 border-bottom pb-2">Especificaciones Técnicas</h2>
                <div class="row g-3 mb-4">
                    
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Color</label>
                        <select name="color" class="form-select">
                            <option value="">-- N/A --</option>
                            <?php foreach ($opcionesColor as $opcion): ?>
                                <option value="<?php echo htmlspecialchars($opcion); ?>" <?php echo ($colorActual == $opcion) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($opcion); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <?php 
                        $especificaciones = ['Unidad de Medida' => 'unidad_medida', 'Calibre' => 'calibre', 'Cédula (CED)' => 'ced'];
                        $medidas = ['Metros' => 'metros', 'Cm' => 'cm', 'Kg' => 'kg', 'Toneladas (Ton)' => 'ton'];
                    ?>
                    <?php foreach($especificaciones as $label => $name): ?>
                        <div class="col-md-3"><label class="form-label fw-bold"><?php echo $label; ?></label><input name="<?php echo $name; ?>" type="text" class="form-control" value="<?php echo htmlspecialchars($producto[$name] ?? ''); ?>"></div>
                    <?php endforeach; ?>
                    <?php foreach($medidas as $label => $name): ?>
                        <div class="col-md-3"><label class="form-label fw-bold"><?php echo $label; ?></label><input name="<?php echo $name; ?>" type="number" step="0.01" class="form-control" value="<?php echo htmlspecialchars($producto[$name] ?? ''); ?>"></div>
                    <?php endforeach; ?>
                </div>

                <div class="d-flex gap-2 pt-3 border-top mt-2">
                    <button class="btn btn-primary px-5 fw-bold" type="submit">Actualizar Cambios</button>
                    <a href="listado.php"  class="btn btn-danger fw-bold px-4">Cancelar</a>
                </div>
            </form>

            <?php if (isset($_SESSION['mensaje'])): ?>
                <div id="resumen" class="mt-5 p-4 bg-light border-start border-success border-4 rounded shadow-sm">
                    <h5 class="text-success fw-bold mb-3"><?php echo htmlspecialchars($_SESSION['mensaje']); ?></h5>
                    
                    <div class="row g-3 small mb-3">
                        <div class="col-md-6">
                            <ul class="list-unstyled mb-0">
                                <li><strong>Nombre:</strong> <?php echo htmlspecialchars($_SESSION['datos_recientes']['nombre_producto'] ?? 'N/A'); ?></li>
                                <li><strong>Precio:</strong> $<?php echo htmlspecialchars($_SESSION['datos_recientes']['precio'] ?? '0.00'); ?></li>
                                <li><strong>Color:</strong> <?php echo htmlspecialchars($_SESSION['datos_recientes']['color'] ?? 'N/A'); ?></li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled mb-0">
                                <li><strong>Toneladas:</strong> <?php echo htmlspecialchars($_SESSION['datos_recientes']['ton'] ?? '0'); ?></li>
                                <li><strong>Calibre:</strong> <?php echo htmlspecialchars($_SESSION['datos_recientes']['calibre'] ?? 'N/A'); ?></li>
                                <li><strong>Imagen:</strong> <?php echo htmlspecialchars($_SESSION['datos_recientes']['ImagenesProducto'] ?? 'Sin imagen'); ?></li>
                            </ul>
                        </div>
                    </div>
                    <hr>
                    
                    <div class="d-flex align-items-center gap-2 mt-3">
                        <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                        <span class="text-muted fst-italic small">Redirigiendo al catálogo en 4 segundos...</span>
                    </div>
                </div>
                
                <script>
                    document.getElementById('resumen').scrollIntoView({ behavior: 'smooth' });
                    setTimeout(() => { window.location.href = "listado.php"; }, 4000);
                </script>
                
                <?php unset($_SESSION['mensaje'], $_SESSION['datos_recientes']); ?>
            <?php endif; ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="app.js"></script>
</body>
</html>