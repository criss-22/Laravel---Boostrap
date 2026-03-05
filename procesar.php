<?php
session_start();
require_once 'api.php';

// FUNCIÓN RECOLECTORA CON LIMPIEZA ---
function obtenerDatosDelBody(): array {
    return [
        // se usa trim() para borrar espacios accidentales al inicio/final
        'id_categoria'    => isset($_POST['id_categoria']) ? trim($_POST['id_categoria']) : '',
        'nombre_producto' => isset($_POST['nombre_producto']) ? trim($_POST['nombre_producto']) : '',
        'precio'          => isset($_POST['precio']) ? trim($_POST['precio']) : '0',
        'unidad_medida'   => isset($_POST['unidad_medida']) ? trim($_POST['unidad_medida']) : '',
        'calibre'         => isset($_POST['calibre']) ? trim($_POST['calibre']) : '',
        'color'           => isset($_POST['color']) ? trim($_POST['color']) : '',
        'ced'             => isset($_POST['ced']) ? trim($_POST['ced']) : '',
        'metros'          => isset($_POST['metros']) ? trim($_POST['metros']) : '0',
        'kg'              => isset($_POST['kg']) ? trim($_POST['kg']) : '0',
        'cm'              => isset($_POST['cm']) ? trim($_POST['cm']) : '0',
        'ton'             => isset($_POST['ton']) ? trim($_POST['ton']) : '0',
        'imagen_actual'   => isset($_POST['imagen_actual']) ? trim($_POST['imagen_actual']) : ''
    ];
}

$producto = obtenerDatosDelBody();
$accion   = $_POST['accion'] ?? '';
$id_prod  = $_POST['id_producto'] ?? '';

// ---VALIDACIONES PREVIAS Antes de llamar a la API ---
$errores = [];

if ($accion === 'crear' || $accion === 'editar') {
    // Validar campos obligatorios
    if (empty($producto['nombre_producto'])) {
        $errores[] = "El nombre del producto es obligatorio.";
    }
    if (empty($producto['id_categoria'])) {
        $errores[] = "Debes seleccionar una categoría.";
    }

    // Validar que los campos numéricos sean válidos
    if (!is_numeric($producto['precio'])) {
        $errores[] = "El precio debe ser un valor numérico.";
    }

    // Si es edición, el ID es obligatorio
    if ($accion === 'editar' && empty($id_prod)) {
        $errores[] = "No se puede editar: ID de producto no encontrado.";
    }
}

// Si hay errores de validación, detenemos todo y regresamos
if (!empty($errores)) {
    $_SESSION['error'] = implode("<br>", $errores);
    // Redirigir según la acción
    if ($accion === 'editar') {
        header("Location: edit.php?id=" . $id_prod);
    } else {
        header("Location: agregar.php");
    }
    exit();
}

// ---MANEJO DE LA IMAGEN ---
$esFormData = false; //---Siempre sera false ya no puede recibir formatos de imagen
$imagenSubida = $_FILES['ImagenesProducto'] ?? null;
$nombreImgSession = $producto['imagen_actual'];

if ($imagenSubida && $imagenSubida['error'] === UPLOAD_ERR_OK) {
    $producto['ImagenesProducto'] = $imagenSubida['name'];//-----Solo se extrae el nombre de la imagen
    $nombreImgSession = $imagenSubida['name'];
} else {
    if (empty($producto['imagen_actual'])) {
        $producto['ImagenesProducto'] = 'WWW'; 
        $nombreImgSession = 'Sin imagen';
    } else {
        $producto['ImagenesProducto'] = $producto['imagen_actual'];
    }
}

$datosParaSesion = $producto;
$datosParaSesion['ImagenesProducto'] = $nombreImgSession;

// ---ACCIONES SWITCH ---
switch ($accion) {
    case 'crear':
        $resultado = consumirAPI(API_URL, 'POST', $producto, $esFormData);  
        
        if ($resultado && (isset($resultado['id']) || isset($resultado['id_producto']))) {
            $_SESSION['mensaje'] = "Producto guardado con éxito";
            $_SESSION['datos_recientes'] = $datosParaSesion;
            $_SESSION['alerta_exito'] = "El nuevo producto ha sido agregado al catálogo exitosamente."; 
            header("Location: agregar.php");
        } else {
            manejarErrorAPI($resultado);
            header("Location: agregar.php");
        }
        break;

    case 'editar':
        $resultado = consumirAPI(API_URL . '/' . $id_prod, 'PUT', $producto, $esFormData);
        
        // validacion de éxito en edición
        if ($resultado && !isset($resultado['errors'])) {
            $_SESSION['mensaje'] = "Cambios actualizados correctamente";
            $_SESSION['datos_recientes'] = $datosParaSesion;
            $_SESSION['alerta_exito'] = "Los datos del producto han sido actualizados.";
            header("Location: edit.php?id=" . $id_prod);
        } else {
            manejarErrorAPI($resultado);
            header("Location: edit.php?id=" . $id_prod);
        }
        break;

    case 'eliminar':
        $resultado = consumirAPI(API_URL . '/' . $id_prod, 'DELETE');
        if ($resultado) {
            $_SESSION['alerta_exito'] = "El producto ha sido eliminado permanentemente del catálogo.";
        } else {
            $_SESSION['error'] = "No se pudo eliminar el producto de la base de datos.";
        }
        header("Location: listado.php");
        break;

    default:
        $_SESSION['error'] = "Acción no reconocida.";
        header("Location: listado.php");
        break;
}

// Función auxiliar para no repetir código de errores
function manejarErrorAPI($resultado) {
    $motivo = "La base de datos rechazó la solicitud.";
    if (is_array($resultado)) {
        if (isset($resultado['message'])) $motivo = $resultado['message'];
        if (isset($resultado['errors'])) {
            $motivo .= " Detalles: " . json_encode($resultado['errors']);
        }
    }
    $_SESSION['error'] = $motivo;
}

exit();
?>