<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/db.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM propiedades WHERE id = $id";
$result = $conn->query($sql);
$propiedad = $result->fetch_assoc();
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $conn->real_escape_string($_POST['titulo']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $habitaciones = intval($_POST['habitaciones']);
    $banos = intval($_POST['banos']);
    $metros = intval($_POST['metros']);
    $imagen = $conn->real_escape_string($_POST['imagen']);
    $sql = "UPDATE propiedades SET titulo='$titulo', descripcion='$descripcion', precio=$precio, habitaciones=$habitaciones, banos=$banos, metros=$metros, imagen='$imagen' WHERE id=$id";
    if ($conn->query($sql)) {
        $mensaje = 'Propiedad actualizada correctamente.';
    } else {
        $mensaje = 'Error al actualizar la propiedad.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Propiedad | Admin</title>
    <link href="../assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-900">
    <main class="container mx-auto px-4 py-10">
        <h2 class="text-2xl font-semibold mb-6">Editar Propiedad</h2>
        <?php if($mensaje): ?>
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>
        <form method="POST" class="bg-white rounded-lg shadow p-6 max-w-lg mx-auto">
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="titulo">Título</label>
                <input class="w-full border border-gray-300 rounded px-3 py-2" type="text" name="titulo" id="titulo" value="<?php echo $propiedad['titulo']; ?>" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="descripcion">Descripción</label>
                <textarea class="w-full border border-gray-300 rounded px-3 py-2" name="descripcion" id="descripcion" required><?php echo $propiedad['descripcion']; ?></textarea>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="precio">Precio</label>
                <input class="w-full border border-gray-300 rounded px-3 py-2" type="number" name="precio" id="precio" value="<?php echo $propiedad['precio']; ?>" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="habitaciones">Habitaciones</label>
                <input class="w-full border border-gray-300 rounded px-3 py-2" type="number" name="habitaciones" id="habitaciones" value="<?php echo $propiedad['habitaciones']; ?>" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="banos">Baños</label>
                <input class="w-full border border-gray-300 rounded px-3 py-2" type="number" name="banos" id="banos" value="<?php echo $propiedad['banos']; ?>" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="metros">Metros</label>
                <input class="w-full border border-gray-300 rounded px-3 py-2" type="number" name="metros" id="metros" value="<?php echo $propiedad['metros']; ?>" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="imagen">URL de Imagen</label>
                <input class="w-full border border-gray-300 rounded px-3 py-2" type="text" name="imagen" id="imagen" value="<?php echo $propiedad['imagen']; ?>">
            </div>
            <button class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800" type="submit">Actualizar</button>
        </form>
    </main>
</body>
</html>
