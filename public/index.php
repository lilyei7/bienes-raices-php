<?php
require_once '../includes/db.php';

// Obtener propiedades destacadas
$propiedades_destacadas = obtenerPropiedades($conn, ['destacada' => true], 6);
$total_propiedades = count(obtenerPropiedades($conn));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienes Raíces - Encuentra tu hogar ideal</title>
    <meta name="description" content="Encuentra las mejores propiedades en venta y renta. Casas, departamentos, terrenos y más.">
    <link href="../assets/css/tailwind.css" rel="stylesheet">
    <script src="../assets/js/main.js" defer></script>
</head>
<body class="bg-gray-100 text-gray-900">
    <!-- Header -->
    <header class="bg-white shadow-lg">
        <div class="container mx-auto px-4 py-6">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <h1 class="text-3xl font-bold text-blue-700">🏠 Bienes Raíces</h1>
                </div>
                
                <!-- Navegación Desktop -->
                <nav class="hidden md:flex space-x-6">
                    <a href="index.php" class="text-blue-700 font-semibold">Inicio</a>
                    <a href="propiedades.php" class="text-gray-700 hover:text-blue-700 transition">Propiedades</a>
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
                <a href="index.php" class="block py-2 text-blue-700 font-semibold">Inicio</a>
                <a href="propiedades.php" class="block py-2 text-gray-700">Propiedades</a>
                <a href="contacto.php" class="block py-2 text-gray-700">Contacto</a>
                <a href="../admin/login.php" class="block py-2 text-gray-700">Admin</a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section py-20 text-center">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl md:text-6xl font-bold mb-6">Encuentra tu hogar ideal</h2>
            <p class="text-xl mb-8 opacity-90">Descubre las mejores propiedades en las mejores ubicaciones</p>
            
            <!-- Barra de búsqueda -->
            <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-lg p-6">
                <div class="flex flex-col md:flex-row gap-4">
                    <input type="text" id="search-input" placeholder="Buscar por ubicación, tipo..." 
                           class="search-bar flex-1">
                    <select class="search-bar">
                        <option value="">Tipo de propiedad</option>
                        <option value="casa">Casa</option>
                        <option value="departamento">Departamento</option>
                        <option value="terreno">Terreno</option>
                        <option value="oficina">Oficina</option>
                    </select>
                    <button class="btn btn-primary px-8">Buscar</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Filtros rápidos -->
    <section class="py-10">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap justify-center gap-4">
                <button class="filter-chip" data-grupo="operacion" data-filtro="operacion" data-valor="">Todos</button>
                <button class="filter-chip" data-grupo="operacion" data-filtro="operacion" data-valor="venta">En Venta</button>
                <button class="filter-chip" data-grupo="operacion" data-filtro="operacion" data-valor="renta">En Renta</button>
                <button class="filter-chip" data-grupo="tipo" data-filtro="tipo" data-valor="casa">Casas</button>
                <button class="filter-chip" data-grupo="tipo" data-filtro="tipo" data-valor="departamento">Departamentos</button>
                <button class="filter-chip" data-grupo="tipo" data-filtro="tipo" data-valor="terreno">Terrenos</button>
            </div>
        </div>
    </section>

    <!-- Estadísticas -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
                <div class="p-6">
                    <div class="text-4xl font-bold text-blue-700 mb-2"><?php echo $total_propiedades; ?></div>
                    <div class="text-gray-600">Propiedades Disponibles</div>
                </div>
                <div class="p-6">
                    <div class="text-4xl font-bold text-blue-700 mb-2">5+</div>
                    <div class="text-gray-600">Años de Experiencia</div>
                </div>
                <div class="p-6">
                    <div class="text-4xl font-bold text-blue-700 mb-2">500+</div>
                    <div class="text-gray-600">Clientes Satisfechos</div>
                </div>
                <div class="p-6">
                    <div class="text-4xl font-bold text-blue-700 mb-2">24/7</div>
                    <div class="text-gray-600">Atención al Cliente</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Propiedades Destacadas -->
    <main class="container mx-auto px-4 py-16">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold mb-4">Propiedades Destacadas</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Descubre nuestras propiedades más exclusivas, seleccionadas especialmente por su ubicación, características y valor.</p>
            <div id="results-counter" class="mt-4 text-sm text-gray-500">
                <?php echo count($propiedades_destacadas); ?> propiedades destacadas
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (!empty($propiedades_destacadas)): ?>
                <?php foreach ($propiedades_destacadas as $propiedad): ?>
                <div class="property-card card transition-transform hover:scale-105" 
                     data-tipo="<?php echo $propiedad['tipo']; ?>"
                     data-operacion="<?php echo $propiedad['operacion']; ?>"
                     data-precio="<?php echo $propiedad['precio']; ?>"
                     data-habitaciones="<?php echo $propiedad['habitaciones']; ?>"
                     data-ubicacion="<?php echo $propiedad['ciudad'] . ' ' . $propiedad['estado']; ?>">
                    
                    <div class="relative">
                        <img src="<?php echo $propiedad['imagen'] ?: 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800'; ?>" 
                             alt="<?php echo htmlspecialchars($propiedad['titulo']); ?>" 
                             class="w-full h-64 object-cover rounded-lg mb-4">
                        
                        <!-- Badge de operación -->
                        <div class="absolute top-4 left-4 bg-blue-700 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            <?php echo ucfirst($propiedad['operacion']); ?>
                        </div>
                        
                        <!-- Botón favorito -->
                        <button class="btn-favorito absolute top-4 right-4 w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-lg"
                                data-propiedad-id="<?php echo $propiedad['id']; ?>">
                            🤍
                        </button>
                    </div>
                    
                    <div class="p-2">
                        <h3 class="property-title text-xl font-bold mb-2"><?php echo htmlspecialchars($propiedad['titulo']); ?></h3>
                        <p class="property-description text-gray-600 mb-3 text-sm">
                            <?php echo htmlspecialchars(substr($propiedad['descripcion'], 0, 100)) . '...'; ?>
                        </p>
                        
                        <!-- Características -->
                        <div class="flex flex-wrap gap-4 mb-4 text-sm text-gray-600">
                            <?php if ($propiedad['habitaciones'] > 0): ?>
                            <span class="flex items-center gap-1">
                                🛏️ <?php echo $propiedad['habitaciones']; ?> hab.
                            </span>
                            <?php endif; ?>
                            <?php if ($propiedad['banos'] > 0): ?>
                            <span class="flex items-center gap-1">
                                🚿 <?php echo $propiedad['banos']; ?> baños
                            </span>
                            <?php endif; ?>
                            <span class="flex items-center gap-1">
                                📐 <?php echo number_format($propiedad['metros']); ?>m²
                            </span>
                        </div>
                        
                        <!-- Ubicación -->
                        <p class="text-gray-500 text-sm mb-4 flex items-center gap-1">
                            📍 <?php echo htmlspecialchars($propiedad['ciudad'] . ', ' . $propiedad['estado']); ?>
                        </p>
                        
                        <!-- Precio y acciones -->
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-2xl font-bold text-blue-700">
                                    <?php echo formatearPrecio($propiedad['precio']); ?>
                                    <?php if ($propiedad['operacion'] === 'renta'): ?>
                                        <span class="text-sm text-gray-500">/mes</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <a href="detalle.php?id=<?php echo $propiedad['id']; ?>" 
                                   class="btn btn-primary text-sm">Ver Detalles</a>
                                <button onclick="compartirPropiedad(<?php echo $propiedad['id']; ?>, '<?php echo addslashes($propiedad['titulo']); ?>')"
                                        class="btn bg-gray-200 text-gray-700 text-sm">Compartir</button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-xl">No hay propiedades disponibles en este momento.</p>
                    <a href="contacto.php" class="btn btn-primary mt-4">Contáctanos para más información</a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Botón ver más -->
        <div class="text-center mt-12">
            <a href="propiedades.php" class="btn btn-primary px-8 py-3">Ver Todas las Propiedades</a>
        </div>
    </main>

    <!-- Sección de servicios -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Nuestros Servicios</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6">
                    <div class="text-4xl mb-4">🏡</div>
                    <h3 class="text-xl font-bold mb-2">Venta de Propiedades</h3>
                    <p class="text-gray-600">Ayudamos a vender tu propiedad al mejor precio y en el menor tiempo posible.</p>
                </div>
                <div class="text-center p-6">
                    <div class="text-4xl mb-4">🔑</div>
                    <h3 class="text-xl font-bold mb-2">Renta de Propiedades</h3>
                    <p class="text-gray-600">Encuentra la propiedad perfecta para rentar, con todas las comodidades que necesitas.</p>
                </div>
                <div class="text-center p-6">
                    <div class="text-4xl mb-4">💼</div>
                    <h3 class="text-xl font-bold mb-2">Asesoría Inmobiliaria</h3>
                    <p class="text-gray-600">Te brindamos asesoría profesional para tomar las mejores decisiones inmobiliarias.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">🏠 Bienes Raíces</h3>
                    <p class="text-gray-300">Tu socio confiable en el mundo inmobiliario. Encuentra tu hogar ideal con nosotros.</p>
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
</body>
</html>
