<?php
require_once '../includes/db.php';

// Obtener filtros de la URL
$filtros = [
    'tipo' => $_GET['tipo'] ?? '',
    'operacion' => $_GET['operacion'] ?? '',
    'precio_min' => $_GET['precio_min'] ?? '',
    'precio_max' => $_GET['precio_max'] ?? '',
    'habitaciones' => $_GET['habitaciones'] ?? '',
    'ciudad' => $_GET['ciudad'] ?? '',
    'busqueda' => $_GET['busqueda'] ?? ''
];

// Limpiar filtros vacíos
$filtros = array_filter($filtros, function($valor) {
    return $valor !== '';
});

// Obtener propiedades con filtros
$propiedades = obtenerPropiedades($conn, $filtros);
$total_propiedades = count($propiedades);

// Paginación
$propiedades_por_pagina = 12;
$pagina_actual = max(1, intval($_GET['pagina'] ?? 1));
$offset = ($pagina_actual - 1) * $propiedades_por_pagina;
$total_paginas = ceil($total_propiedades / $propiedades_por_pagina);

// Obtener propiedades para la página actual
$propiedades_pagina = array_slice($propiedades, $offset, $propiedades_por_pagina);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Propiedades | Bienes Raíces</title>
    <meta name="description" content="Explora todas nuestras propiedades disponibles. Filtra por tipo, precio, ubicación y más.">
    <link href="../assets/css/tailwind.css" rel="stylesheet">
    <script src="../assets/js/main.js" defer></script>
</head>
<body class="bg-gray-100 text-gray-900">
    <!-- Header -->
    <header class="bg-white shadow-lg">
        <div class="container mx-auto px-4 py-6">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <h1 class="text-3xl font-bold text-blue-700">🏠 <a href="index.php">Bienes Raíces</a></h1>
                </div>
                
                <!-- Navegación Desktop -->
                <nav class="hidden md:flex space-x-6">
                    <a href="index.php" class="text-gray-700 hover:text-blue-700 transition">Inicio</a>
                    <a href="propiedades.php" class="text-blue-700 font-semibold">Propiedades</a>
                    <a href="contacto.php" class="text-gray-700 hover:text-blue-700 transition">Contacto</a>
                    <a href="../admin/login.php" class="text-gray-700 hover:text-blue-700 transition">Admin</a>
                </nav>
                
                <!-- Botón menú móvil -->
                <button id="mobile-menu-btn" class="md:hidden p-2">
                    <span class="block w-6 h-0.5 bg-gray-700 mb-1"></span>
                    <span class="block w-6 h-0.5 bg-gray-700 mb-1"></span>
                    <span class="block w-6 h-0.5 bg-gray-700"></span>
                </button>
            </div>
            
            <!-- Navegación Móvil -->
            <nav id="mobile-menu" class="hidden md:hidden mt-4 pb-4 border-t pt-4">
                <a href="index.php" class="block py-2 text-gray-700">Inicio</a>
                <a href="propiedades.php" class="block py-2 text-blue-700 font-semibold">Propiedades</a>
                <a href="contacto.php" class="block py-2 text-gray-700">Contacto</a>
                <a href="../admin/login.php" class="block py-2 text-gray-700">Admin</a>
            </nav>
        </div>
    </header>

    <main class="container mx-auto px-4 py-10">
        <!-- Título y búsqueda -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold mb-4">Todas las Propiedades</h2>
            <p class="text-gray-600 mb-6">Encuentra la propiedad perfecta para ti</p>
            
            <!-- Barra de búsqueda mejorada -->
            <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-lg p-6 mb-8">
                <form method="GET" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <input type="text" name="busqueda" value="<?php echo htmlspecialchars($filtros['busqueda'] ?? ''); ?>" 
                               placeholder="Buscar por ubicación, título..." class="search-bar">
                        
                        <select name="tipo" class="search-bar">
                            <option value="">Tipo de propiedad</option>
                            <option value="casa" <?php echo ($filtros['tipo'] ?? '') === 'casa' ? 'selected' : ''; ?>>Casa</option>
                            <option value="departamento" <?php echo ($filtros['tipo'] ?? '') === 'departamento' ? 'selected' : ''; ?>>Departamento</option>
                            <option value="terreno" <?php echo ($filtros['tipo'] ?? '') === 'terreno' ? 'selected' : ''; ?>>Terreno</option>
                            <option value="oficina" <?php echo ($filtros['tipo'] ?? '') === 'oficina' ? 'selected' : ''; ?>>Oficina</option>
                            <option value="local" <?php echo ($filtros['tipo'] ?? '') === 'local' ? 'selected' : ''; ?>>Local</option>
                        </select>
                        
                        <select name="operacion" class="search-bar">
                            <option value="">Operación</option>
                            <option value="venta" <?php echo ($filtros['operacion'] ?? '') === 'venta' ? 'selected' : ''; ?>>Venta</option>
                            <option value="renta" <?php echo ($filtros['operacion'] ?? '') === 'renta' ? 'selected' : ''; ?>>Renta</option>
                        </select>
                        
                        <select name="habitaciones" class="search-bar">
                            <option value="">Habitaciones</option>
                            <option value="1" <?php echo ($filtros['habitaciones'] ?? '') === '1' ? 'selected' : ''; ?>>1+</option>
                            <option value="2" <?php echo ($filtros['habitaciones'] ?? '') === '2' ? 'selected' : ''; ?>>2+</option>
                            <option value="3" <?php echo ($filtros['habitaciones'] ?? '') === '3' ? 'selected' : ''; ?>>3+</option>
                            <option value="4" <?php echo ($filtros['habitaciones'] ?? '') === '4' ? 'selected' : ''; ?>>4+</option>
                        </select>
                    </div>
                    
                    <!-- Filtros de precio -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <input type="number" name="precio_min" value="<?php echo htmlspecialchars($filtros['precio_min'] ?? ''); ?>" 
                               placeholder="Precio mínimo" class="search-bar">
                        <input type="number" name="precio_max" value="<?php echo htmlspecialchars($filtros['precio_max'] ?? ''); ?>" 
                               placeholder="Precio máximo" class="search-bar">
                        <input type="text" name="ciudad" value="<?php echo htmlspecialchars($filtros['ciudad'] ?? ''); ?>" 
                               placeholder="Ciudad" class="search-bar">
                    </div>
                    
                    <div class="flex flex-col md:flex-row gap-4 justify-center">
                        <button type="submit" class="btn btn-primary px-8">Buscar</button>
                        <a href="propiedades.php" class="btn bg-gray-200 text-gray-700 px-8">Limpiar Filtros</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Resultados y ordenamiento -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6">
            <div id="results-counter" class="text-gray-600 mb-4 md:mb-0">
                Mostrando <?php echo count($propiedades_pagina); ?> de <?php echo $total_propiedades; ?> propiedades
            </div>
            
            <div class="flex items-center gap-2">
                <label for="ordenar" class="text-sm text-gray-600">Ordenar por:</label>
                <select id="ordenar" onchange="ordenarPropiedades()" class="border border-gray-300 rounded px-3 py-1 text-sm">
                    <option value="fecha_desc">Más recientes</option>
                    <option value="precio_asc">Precio menor</option>
                    <option value="precio_desc">Precio mayor</option>
                    <option value="metros_desc">Más grandes</option>
                </select>
            </div>
        </div>

        <!-- Grid de propiedades -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php if (!empty($propiedades_pagina)): ?>
                <?php foreach ($propiedades_pagina as $propiedad): ?>
                <div class="property-card card hover:shadow-lg transition-all duration-300" 
                     data-tipo="<?php echo $propiedad['tipo']; ?>"
                     data-operacion="<?php echo $propiedad['operacion']; ?>"
                     data-precio="<?php echo $propiedad['precio']; ?>"
                     data-habitaciones="<?php echo $propiedad['habitaciones']; ?>"
                     data-ubicacion="<?php echo $propiedad['ciudad'] . ' ' . $propiedad['estado']; ?>">
                    
                    <div class="relative">
                        <img src="<?php echo $propiedad['imagen'] ?: 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800'; ?>" 
                             alt="<?php echo htmlspecialchars($propiedad['titulo']); ?>" 
                             class="w-full h-48 object-cover rounded-lg mb-4">
                        
                        <!-- Badge de operación -->
                        <div class="absolute top-2 left-2 bg-blue-700 text-white px-2 py-1 rounded-full text-xs font-semibold">
                            <?php echo ucfirst($propiedad['operacion']); ?>
                        </div>
                        
                        <!-- Badge de tipo -->
                        <div class="absolute top-2 right-12 bg-gray-800 bg-opacity-75 text-white px-2 py-1 rounded-full text-xs">
                            <?php echo ucfirst($propiedad['tipo']); ?>
                        </div>
                        
                        <!-- Botón favorito -->
                        <button class="btn-favorito absolute top-2 right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-lg text-sm"
                                data-propiedad-id="<?php echo $propiedad['id']; ?>">
                            🤍
                        </button>
                        
                        <?php if ($propiedad['destacada']): ?>
                        <div class="absolute bottom-2 left-2 bg-yellow-500 text-white px-2 py-1 rounded-full text-xs font-semibold">
                            ⭐ Destacada
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div>
                        <h3 class="property-title font-bold text-lg mb-2 line-clamp-2">
                            <?php echo htmlspecialchars($propiedad['titulo']); ?>
                        </h3>
                        
                        <p class="property-description text-gray-600 text-sm mb-3 line-clamp-2">
                            <?php echo htmlspecialchars(substr($propiedad['descripcion'], 0, 80)) . '...'; ?>
                        </p>
                        
                        <!-- Características compactas -->
                        <div class="flex flex-wrap gap-2 mb-3 text-xs text-gray-600">
                            <?php if ($propiedad['habitaciones'] > 0): ?>
                            <span class="bg-gray-100 px-2 py-1 rounded">
                                🛏️ <?php echo $propiedad['habitaciones']; ?>
                            </span>
                            <?php endif; ?>
                            <?php if ($propiedad['banos'] > 0): ?>
                            <span class="bg-gray-100 px-2 py-1 rounded">
                                🚿 <?php echo $propiedad['banos']; ?>
                            </span>
                            <?php endif; ?>
                            <span class="bg-gray-100 px-2 py-1 rounded">
                                📐 <?php echo number_format($propiedad['metros']); ?>m²
                            </span>
                        </div>
                        
                        <!-- Ubicación -->
                        <p class="text-gray-500 text-xs mb-3 flex items-center gap-1">
                            📍 <?php echo htmlspecialchars($propiedad['ciudad'] . ', ' . $propiedad['estado']); ?>
                        </p>
                        
                        <!-- Precio -->
                        <div class="mb-4">
                            <p class="text-xl font-bold text-blue-700">
                                <?php echo formatearPrecio($propiedad['precio']); ?>
                                <?php if ($propiedad['operacion'] === 'renta'): ?>
                                    <span class="text-xs text-gray-500">/mes</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        
                        <!-- Acciones -->
                        <div class="flex gap-2">
                            <a href="detalle.php?id=<?php echo $propiedad['id']; ?>" 
                               class="btn btn-primary flex-1 text-center text-sm">Ver Detalles</a>
                            <button onclick="compartirPropiedad(<?php echo $propiedad['id']; ?>, '<?php echo addslashes($propiedad['titulo']); ?>')"
                                    class="btn bg-gray-200 text-gray-700 text-sm p-2">📤</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center py-16">
                    <div class="text-6xl mb-4">🔍</div>
                    <h3 class="text-2xl font-semibold text-gray-700 mb-2">No se encontraron propiedades</h3>
                    <p class="text-gray-500 mb-6">Intenta ajustar tus filtros de búsqueda</p>
                    <a href="propiedades.php" class="btn btn-primary">Limpiar Filtros</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Paginación -->
        <?php if ($total_paginas > 1): ?>
        <div class="mt-12 flex justify-center">
            <nav class="flex items-center gap-2">
                <?php if ($pagina_actual > 1): ?>
                    <a href="?<?php echo http_build_query(array_merge($_GET, ['pagina' => $pagina_actual - 1])); ?>" 
                       class="btn bg-gray-200 text-gray-700">← Anterior</a>
                <?php endif; ?>
                
                <?php for ($i = max(1, $pagina_actual - 2); $i <= min($total_paginas, $pagina_actual + 2); $i++): ?>
                    <a href="?<?php echo http_build_query(array_merge($_GET, ['pagina' => $i])); ?>" 
                       class="btn <?php echo $i === $pagina_actual ? 'btn-primary' : 'bg-gray-200 text-gray-700'; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($pagina_actual < $total_paginas): ?>
                    <a href="?<?php echo http_build_query(array_merge($_GET, ['pagina' => $pagina_actual + 1])); ?>" 
                       class="btn bg-gray-200 text-gray-700">Siguiente →</a>
                <?php endif; ?>
            </nav>
        </div>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12 mt-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">🏠 Bienes Raíces</h3>
                    <p class="text-gray-300">Tu socio confiable en el mundo inmobiliario.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Enlaces Rápidos</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="index.php" class="hover:text-white transition">Inicio</a></li>
                        <li><a href="propiedades.php" class="hover:text-white transition">Propiedades</a></li>
                        <li><a href="contacto.php" class="hover:text-white transition">Contacto</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Contacto</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li>📞 +52 55 1234 5678</li>
                        <li>📧 info@bienesraices.com</li>
                        <li>📍 Ciudad de México</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Síguenos</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-white transition">Facebook</a>
                        <a href="#" class="text-gray-300 hover:text-white transition">Twitter</a>
                        <a href="#" class="text-gray-300 hover:text-white transition">Instagram</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; <?php echo date('Y'); ?> Bienes Raíces. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script>
        function ordenarPropiedades() {
            const ordenar = document.getElementById('ordenar').value;
            const urlParams = new URLSearchParams(window.location.search);
            urlParams.set('orden', ordenar);
            window.location.search = urlParams.toString();
        }
    </script>
</body>
</html>
