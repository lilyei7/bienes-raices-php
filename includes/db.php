<?php
// Configuración de conexión a la base de datos MySQL
$host = 'jhayco-xdxd.db.tb-hosting.com';
$user = 'jhayco_jhayco';
$pass = 'javape79E#';
$db = 'jhayco_xdxd';

// Establecer conexión con manejo de errores mejorado
try {
    $conn = new mysqli($host, $user, $pass, $db);
    
    // Configurar charset para caracteres especiales
    $conn->set_charset("utf8mb4");
    
    if ($conn->connect_error) {
        throw new Exception('Error de conexión: ' . $conn->connect_error);
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    die('Error de conexión a la base de datos. Por favor, contacte al administrador.');
}

// Funciones auxiliares para la base de datos

/**
 * Ejecuta una consulta preparada de forma segura
 */
function ejecutarConsulta($conn, $sql, $params = [], $types = '') {
    try {
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            throw new Exception('Error en la preparación de la consulta: ' . $conn->error);
        }
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        
        if ($stmt->error) {
            throw new Exception('Error en la ejecución: ' . $stmt->error);
        }
        
        return $stmt;
    } catch (Exception $e) {
        error_log($e->getMessage());
        return false;
    }
}

/**
 * Obtiene propiedades con filtros
 */
function obtenerPropiedades($conn, $filtros = [], $limite = null, $orden = 'fecha_creacion DESC') {
    $sql = "SELECT p.*, c.nombre as categoria_nombre 
            FROM propiedades p 
            LEFT JOIN categorias c ON p.categoria_id = c.id 
            WHERE p.activa = 1";
    
    $params = [];
    $types = '';
    
    // Aplicar filtros
    if (!empty($filtros['tipo'])) {
        $sql .= " AND p.tipo = ?";
        $params[] = $filtros['tipo'];
        $types .= 's';
    }
    
    if (!empty($filtros['operacion'])) {
        $sql .= " AND p.operacion = ?";
        $params[] = $filtros['operacion'];
        $types .= 's';
    }
    
    if (!empty($filtros['precio_min'])) {
        $sql .= " AND p.precio >= ?";
        $params[] = $filtros['precio_min'];
        $types .= 'd';
    }
    
    if (!empty($filtros['precio_max'])) {
        $sql .= " AND p.precio <= ?";
        $params[] = $filtros['precio_max'];
        $types .= 'd';
    }
    
    if (!empty($filtros['habitaciones'])) {
        $sql .= " AND p.habitaciones >= ?";
        $params[] = $filtros['habitaciones'];
        $types .= 'i';
    }
    
    if (!empty($filtros['ciudad'])) {
        $sql .= " AND p.ciudad LIKE ?";
        $params[] = '%' . $filtros['ciudad'] . '%';
        $types .= 's';
    }
    
    if (!empty($filtros['busqueda'])) {
        $sql .= " AND (p.titulo LIKE ? OR p.descripcion LIKE ? OR p.direccion LIKE ?)";
        $busqueda = '%' . $filtros['busqueda'] . '%';
        $params[] = $busqueda;
        $params[] = $busqueda;
        $params[] = $busqueda;
        $types .= 'sss';
    }
    
    $sql .= " ORDER BY " . $orden;
    
    if ($limite) {
        $sql .= " LIMIT ?";
        $params[] = $limite;
        $types .= 'i';
    }
    
    $stmt = ejecutarConsulta($conn, $sql, $params, $types);
    
    if ($stmt) {
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    return [];
}

/**
 * Obtiene una propiedad por ID
 */
function obtenerPropiedad($conn, $id) {
    $sql = "SELECT p.*, c.nombre as categoria_nombre 
            FROM propiedades p 
            LEFT JOIN categorias c ON p.categoria_id = c.id 
            WHERE p.id = ? AND p.activa = 1";
    
    $stmt = ejecutarConsulta($conn, $sql, [$id], 'i');
    
    if ($stmt) {
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    return null;
}

/**
 * Sanitiza datos de entrada
 */
function sanitizar($dato) {
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

/**
 * Formatea precio para mostrar
 */
function formatearPrecio($precio) {
    return '$' . number_format($precio, 0, '.', ',');
}

/**
 * Valida email
 */
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Genera token CSRF
 */
function generarTokenCSRF() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    
    return $_SESSION['csrf_token'];
}

/**
 * Valida token CSRF
 */
function validarTokenCSRF($token) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
