<?php
session_start();
require_once 'api.php';
$productos = consumirAPI(API_URL, 'GET');

function obtenerRutaImagen(?string $imgData): string {
    if (empty($imgData) || $imgData === 'WWW') return "https://dummyimage.com/100x100/e2e8f0/475569&text=Sin+Imagen";
    return (strpos($imgData, 'http') === 0) ? $imgData : "https://grupoctic.com/genesis/imagenes/" . $imgData;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Admin | Listado de Productos</title>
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
        <?php if (isset($_SESSION['alerta_exito'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4 rounded-3 d-flex align-items-center" role="alert">
            <div>
                <strong class="d-block">¡Operación Exitosa!</strong>
                <span class="small"><?php echo htmlspecialchars($_SESSION['alerta_exito']); ?></span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['alerta_exito']); ?>
        <?php endif; ?>

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4">
            <h1 class="h3 fw-bold text-slate-800 border-orange-bottom pb-2 d-inline-block mb-4">Catálogo de Productos</h1>
            <a href="agregar.php" class="btn btn-orange-custom fw-bold px-4 shadow-sm mt-3 mt-sm-0">+ Agregar Nuevo</a>
        </div>

        <div class="card rounded-lg shadow-md overflow-hidden border border-slate-200 bg-white">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-slate-100 border-bottom border-slate-200">
                        <tr class="text-slate-700 fw-bold">
                            <th class="px-4 py-3">Imagen</th>
                            <th class="px-4 py-3">Nombre</th>
                            <th class="px-4 py-3 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($productos) && is_array($productos)): ?>
                            <?php foreach ($productos as $prod): ?>
                            <tr class="border-bottom border-slate-100">
                                <td class="px-4 py-3">
                                    <img src="<?php echo htmlspecialchars(obtenerRutaImagen($prod['ImagenesProducto'] ?? '')); ?>" 
                                         class="rounded border border-slate-200 shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                                </td>
                                <td class="px-4 py-3 fw-semibold text-slate-800">
                                    <?php echo htmlspecialchars($prod['nombre_producto'] ?? 'Sin nombre'); ?>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="edit.php?id=<?php echo htmlspecialchars($prod['id_producto'] ?? ''); ?>" class="btn btn-primary btn-sm fw-bold px-3 me-1">Editar</a>

                                    <form action="procesar.php" method="POST" class="d-inline">
                                        <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($prod['id_producto'] ?? ''); ?>">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <button class="btn btn-danger btn-sm fw-bold px-3" type="button" onclick="confirmarEliminacion(event)">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center py-4 text-muted">No hay productos en el catálogo.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div class="modal fade" id="modalConfirmacion" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 shadow-lg border-0">
                <div class="modal-body text-center py-5">
                    <h4 class="fw-bold text-dark mb-2">¿Estás seguro?</h4>
                    <p class="text-muted mb-4">Esta acción eliminará el producto de forma permanente.</p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light border fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-danger fw-bold px-4" id="btn-confirmar-accion">Sí, Eliminar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="app.js"></script>
</body>
</html>