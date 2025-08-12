<?php
require_once '../includes/db.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM propiedades WHERE id = $id";
$result = $conn->query($sql);
$propiedad = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $propiedad['titulo'] ?? 'Propiedad'; ?> | Bienes Raíces</title>
    <link href="../assets/css/tailwind.css" rel="stylesheet">
    <script src="../assets/js/main.js" defer></script>
</head>
<body class="bg-gray-100 text-gray-900">
    <header class="bg-white shadow">
        <div class="container mx-auto px-4 py-6 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-blue-700">Bienes Raíces</h1>
            <nav>
                <a href="index.php" class="mx-2 text-gray-700 hover:text-blue-700">Inicio</a>
                <a href="propiedades.php" class="mx-2 text-gray-700 hover:text-blue-700">Propiedades</a>
                <a href="contacto.php" class="mx-2 text-gray-700 hover:text-blue-700">Contacto</a>
            </nav>
        </div>
    </header>
    <main class="container mx-auto px-4 py-10">
        <?php if($propiedad): ?>
        <div class="bg-white rounded-lg shadow p-6 flex flex-col md:flex-row gap-8">
            <img src="<?php echo $propiedad['imagen'] ?: 'https://placehold.co/500x350'; ?>" alt="Propiedad" class="rounded w-full md:w-1/2 mb-4 md:mb-0">
            <div>
                <h2 class="text-2xl font-bold mb-2"><?php echo $propiedad['titulo']; ?></h2>
                <p class="mb-2"><?php echo $propiedad['descripcion']; ?></p>
                <ul class="mb-4">
                    <li><strong>Habitaciones:</strong> <?php echo $propiedad['habitaciones']; ?></li>
                    <li><strong>Baños:</strong> <?php echo $propiedad['banos']; ?></li>
                    <li><strong>Metros:</strong> <?php echo $propiedad['metros']; ?> m²</li>
                </ul>
                <p class="text-blue-700 font-semibold text-xl mb-4">$<?php echo number_format($propiedad['precio'], 2); ?> MXN</p>
                <a href="contacto.php?propiedad=<?php echo $propiedad['id']; ?>" class="inline-block bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">Contactar</a>
            </div>
        </div>
        <?php else: ?>
        <p class="text-red-600">Propiedad no encontrada.</p>
        <?php endif; ?>
    </main>
    <footer class="bg-white shadow mt-10">
        <div class="container mx-auto px-4 py-6 text-center text-gray-500">
            &copy; <?php echo date('Y'); ?> Bienes Raíces. Todos los derechos reservados.
        </div>
    </footer>
</body>
</html>
