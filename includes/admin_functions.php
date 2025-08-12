<?php
require_once '../includes/db.php';

// Sistema de autenticación mejorado
function verificarSesionAdmin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
        header('Location: login.php');
        exit;
    }
    
    // Verificar que la sesión no haya expirado (30 minutos)
    if (isset($_SESSION['ultima_actividad']) && (time() - $_SESSION['ultima_actividad'] > 1800)) {
        session_unset();
        session_destroy();
        header('Location: login.php?mensaje=sesion_expirada');
        exit;
    }
    
    $_SESSION['ultima_actividad'] = time();
}

/**
 * Obtiene estadísticas para el dashboard
 */
function obtenerEstadisticas($conn) {
    $stats = [];
    
    // Total propiedades
    $result = $conn->query("SELECT COUNT(*) as total FROM propiedades WHERE activa = 1");
    $stats['total_propiedades'] = $result->fetch_assoc()['total'];
    
    // Propiedades por tipo
    $result = $conn->query("SELECT tipo, COUNT(*) as cantidad FROM propiedades WHERE activa = 1 GROUP BY tipo");
    $stats['por_tipo'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['por_tipo'][$row['tipo']] = $row['cantidad'];
    }
    
    // Propiedades por operación
    $result = $conn->query("SELECT operacion, COUNT(*) as cantidad FROM propiedades WHERE activa = 1 GROUP BY operacion");
    $stats['por_operacion'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['por_operacion'][$row['operacion']] = $row['cantidad'];
    }
    
    // Contactos pendientes
    $result = $conn->query("SELECT COUNT(*) as total FROM contactos WHERE estado = 'pendiente'");
    $stats['contactos_pendientes'] = $result->fetch_assoc()['total'];
    
    // Propiedades agregadas este mes
    $result = $conn->query("SELECT COUNT(*) as total FROM propiedades WHERE MONTH(fecha_creacion) = MONTH(CURRENT_DATE()) AND YEAR(fecha_creacion) = YEAR(CURRENT_DATE())");
    $stats['propiedades_mes'] = $result->fetch_assoc()['total'];
    
    return $stats;
}

/**
 * Validar y subir imagen
 */
function subirImagen($archivo, $carpeta = 'uploads') {
    if (!isset($archivo['tmp_name']) || empty($archivo['tmp_name'])) {
        return false;
    }
    
    // Crear carpeta si no existe
    if (!file_exists("../$carpeta")) {
        mkdir("../$carpeta", 0755, true);
    }
    
    // Validar tipo de archivo
    $tipos_permitidos = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    if (!in_array($archivo['type'], $tipos_permitidos)) {
        return false;
    }
    
    // Validar tamaño (máximo 5MB)
    if ($archivo['size'] > 5000000) {
        return false;
    }
    
    // Generar nombre único
    $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
    $nombre_archivo = uniqid() . '.' . $extension;
    $ruta_destino = "../$carpeta/" . $nombre_archivo;
    
    if (move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {
        return "$carpeta/" . $nombre_archivo;
    }
    
    return false;
}

/**
 * Redimensionar imagen
 */
function redimensionarImagen($ruta_origen, $ruta_destino, $ancho_max = 800, $alto_max = 600) {
    list($ancho_orig, $alto_orig, $tipo) = getimagesize($ruta_origen);
    
    // Calcular nuevas dimensiones
    $ratio = min($ancho_max / $ancho_orig, $alto_max / $alto_orig);
    $nuevo_ancho = $ancho_orig * $ratio;
    $nuevo_alto = $alto_orig * $ratio;
    
    // Crear imagen según tipo
    switch ($tipo) {
        case IMAGETYPE_JPEG:
            $imagen_orig = imagecreatefromjpeg($ruta_origen);
            break;
        case IMAGETYPE_PNG:
            $imagen_orig = imagecreatefrompng($ruta_origen);
            break;
        case IMAGETYPE_WEBP:
            $imagen_orig = imagecreatefromwebp($ruta_origen);
            break;
        default:
            return false;
    }
    
    // Crear nueva imagen
    $imagen_nueva = imagecreatetruecolor($nuevo_ancho, $nuevo_alto);
    imagecopyresampled($imagen_nueva, $imagen_orig, 0, 0, 0, 0, $nuevo_ancho, $nuevo_alto, $ancho_orig, $alto_orig);
    
    // Guardar imagen
    switch ($tipo) {
        case IMAGETYPE_JPEG:
            imagejpeg($imagen_nueva, $ruta_destino, 85);
            break;
        case IMAGETYPE_PNG:
            imagepng($imagen_nueva, $ruta_destino, 8);
            break;
        case IMAGETYPE_WEBP:
            imagewebp($imagen_nueva, $ruta_destino, 85);
            break;
    }
    
    // Liberar memoria
    imagedestroy($imagen_orig);
    imagedestroy($imagen_nueva);
    
    return true;
}

/**
 * Crear thumbnail de imagen
 */
function crearThumbnail($ruta_imagen, $prefijo = 'thumb_') {
    $info = pathinfo($ruta_imagen);
    $ruta_thumb = $info['dirname'] . '/' . $prefijo . $info['basename'];
    
    if (redimensionarImagen("../$ruta_imagen", "../$ruta_thumb", 300, 200)) {
        return str_replace('../', '', $ruta_thumb);
    }
    
    return false;
}

/**
 * Generar slug para URLs amigables
 */
function generarSlug($texto) {
    $texto = strtolower($texto);
    $texto = preg_replace('/[^a-z0-9\s-]/', '', $texto);
    $texto = preg_replace('/[\s-]+/', '-', $texto);
    return trim($texto, '-');
}

/**
 * Formatear fecha para mostrar
 */
function formatearFecha($fecha, $formato = 'd/m/Y H:i') {
    return date($formato, strtotime($fecha));
}

/**
 * Generar breadcrumbs
 */
function generarBreadcrumbs($pagina_actual) {
    $breadcrumbs = [
        'index.php' => 'Dashboard',
        'propiedades.php' => 'Propiedades',
        'nueva.php' => 'Nueva Propiedad',
        'editar.php' => 'Editar Propiedad',
        'contactos.php' => 'Contactos',
        'configuracion.php' => 'Configuración'
    ];
    
    echo '<nav class="mb-6">';
    echo '<ol class="flex space-x-2 text-sm text-gray-600">';
    echo '<li><a href="index.php" class="hover:text-blue-600">Dashboard</a></li>';
    
    if ($pagina_actual !== 'index.php' && isset($breadcrumbs[$pagina_actual])) {
        echo '<li><span class="mx-2">→</span></li>';
        echo '<li class="text-gray-900 font-semibold">' . $breadcrumbs[$pagina_actual] . '</li>';
    }
    
    echo '</ol>';
    echo '</nav>';
}
?>
