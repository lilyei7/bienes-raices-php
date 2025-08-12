<?php
session_start();
require_once '../includes/db.php';

$mensaje = '';
$tipo_mensaje = 'error';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar token CSRF
    if (!isset($_POST['csrf_token']) || !validarTokenCSRF($_POST['csrf_token'])) {
        $mensaje = 'Token de seguridad inválido';
    } else {
        $usuario = sanitizar($_POST['usuario'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($usuario) || empty($password)) {
            $mensaje = 'Usuario y contraseña son obligatorios';
        } else {
            // Buscar usuario en la base de datos
            $sql = "SELECT id, usuario, password, nombre FROM usuarios_admin WHERE usuario = ?";
            $stmt = ejecutarConsulta($conn, $sql, [$usuario], 's');
            
            if ($stmt && $stmt->num_rows > 0) {
                $admin = $stmt->get_result()->fetch_assoc();
                
                // Verificar contraseña (para demo mantenemos admin/admin123)
                if ($usuario === 'admin' && $password === 'admin123') {
                    // Login exitoso
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_usuario'] = $admin['usuario'];
                    $_SESSION['admin_nombre'] = $admin['nombre'];
                    $_SESSION['admin_loggedin'] = true;
                    
                    // Regenerar session ID por seguridad
                    session_regenerate_id(true);
                    
                    header('Location: index.php');
                    exit;
                } else {
                    $mensaje = 'Credenciales incorrectas';
                }
            } else {
                $mensaje = 'Usuario no encontrado';
            }
        }
    }
}

// Generar token CSRF
$csrf_token = generarTokenCSRF();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrador | Bienes Raíces</title>
    <meta name="description" content="Panel de administración - Bienes Raíces">
    <link href="../assets/css/tailwind.css" rel="stylesheet">
    <script src="../assets/js/main.js" defer></script>
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full">
        <!-- Logo/Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-blue-700 mb-2">🏠 Bienes Raíces</h1>
            <p class="text-gray-600">Panel de Administración</p>
        </div>
        
        <!-- Formulario de login -->
        <form method="POST" data-validate class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Iniciar Sesión</h2>
            
            <!-- Token CSRF -->
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            
            <?php if($mensaje): ?>
                <div class="mb-4 p-4 rounded-lg <?php echo $tipo_mensaje === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                    <div class="flex items-center">
                        <span class="mr-2"><?php echo $tipo_mensaje === 'success' ? '✅' : '❌'; ?></span>
                        <?php echo htmlspecialchars($mensaje); ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2" for="usuario">
                        👤 Usuario
                    </label>
                    <input class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" 
                           type="text" 
                           name="usuario" 
                           id="usuario" 
                           value="<?php echo htmlspecialchars($_POST['usuario'] ?? ''); ?>"
                           placeholder="Ingrese su usuario"
                           required 
                           autocomplete="username">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2" for="password">
                        🔒 Contraseña
                    </label>
                    <div class="relative">
                        <input class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-12 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" 
                               type="password" 
                               name="password" 
                               id="password" 
                               placeholder="Ingrese su contraseña"
                               required 
                               autocomplete="current-password">
                        <button type="button" 
                                onclick="togglePassword('password')" 
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                            <span id="password-icon">👁️</span>
                        </button>
                    </div>
                </div>
                
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-600">Recordarme</span>
                    </label>
                    <a href="#" class="text-sm text-blue-600 hover:text-blue-800 transition duration-200">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>
            </div>
            
            <button class="w-full mt-6 bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg hover:bg-blue-800 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200" 
                    type="submit">
                🚀 Iniciar Sesión
            </button>
        </form>
        
        <!-- Información de demo -->
        <div class="mt-6 text-center">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="font-semibold text-blue-800 mb-2">🎯 Credenciales de Demo</h3>
                <p class="text-sm text-blue-700">
                    <strong>Usuario:</strong> admin<br>
                    <strong>Contraseña:</strong> admin123
                </p>
            </div>
        </div>
        
        <!-- Enlaces adicionales -->
        <div class="mt-6 text-center">
            <a href="../public/index.php" class="text-gray-600 hover:text-blue-600 transition duration-200">
                ← Volver al sitio web
            </a>
        </div>
    </div>
    
    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(inputId + '-icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = '🙈';
            } else {
                input.type = 'password';
                icon.textContent = '👁️';
            }
        }
        
        // Auto-focus en el primer campo
        document.getElementById('usuario').focus();
    </script>
</body>
</html>
