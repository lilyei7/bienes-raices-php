<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/db.php';
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $conn->real_escape_string($_POST['titulo']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $habitaciones = intval($_POST['habitaciones']);
    $banos = intval($_POST['banos']);
    $metros = intval($_POST['metros']);
    $imagen = $conn->real_escape_string($_POST['imagen']);
    $sql = "INSERT INTO propiedades (titulo, descripcion, precio, habitaciones, banos, metros, imagen) VALUES ('$titulo', '$descripcion', $precio, $habitaciones, $banos, $metros, '$imagen')";
    if ($conn->query($sql)) {
        $mensaje = 'Propiedad agregada correctamente.';
    } else {
        $mensaje = 'Error al agregar la propiedad.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Propiedad | Admin</title>
    <link href="../assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-900">
    <main class="container mx-auto px-4 py-10">
        <h2 class="text-2xl font-semibold mb-6">Agregar Nueva Propiedad</h2>
        <?php if($mensaje): ?>
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>
        <form method="POST" class="bg-white rounded-lg shadow p-6 max-w-lg mx-auto">
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="titulo">Título</label>
                <input class="w-full border border-gray-300 rounded px-3 py-2" type="text" name="titulo" id="titulo" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="descripcion">Descripción</label>
                <textarea class="w-full border border-gray-300 rounded px-3 py-2" name="descripcion" id="descripcion" required></textarea>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="precio">Precio</label>
                <input class="w-full border border-gray-300 rounded px-3 py-2" type="number" name="precio" id="precio" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="habitaciones">Habitaciones</label>
                <input class="w-full border border-gray-300 rounded px-3 py-2" type="number" name="habitaciones" id="habitaciones" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="banos">Baños</label>
                <input class="w-full border border-gray-300 rounded px-3 py-2" type="number" name="banos" id="banos" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="metros">Metros</label>
                <input class="w-full border border-gray-300 rounded px-3 py-2" type="number" name="metros" id="metros" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="imagen">URL de Imagen</label>
                <input class="w-full border border-gray-300 rounded px-3 py-2" type="text" name="imagen" id="imagen">
            </div>
            <button class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800" type="submit">Agregar</button>
        </form>
    </main>
</body>
</html>
