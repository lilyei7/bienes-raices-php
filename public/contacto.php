<?php
require_once '../includes/db.php';
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $email = $conn->real_escape_string($_POST['email']);
    $mensaje = $conn->real_escape_string($_POST['mensaje']);
    $sql = "INSERT INTO contactos (nombre, email, mensaje) VALUES ('$nombre', '$email', '$mensaje')";
    if ($conn->query($sql)) {
        $mensaje = 'Mensaje enviado correctamente.';
    } else {
        $mensaje = 'Error al enviar el mensaje.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto | Bienes Raíces</title>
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
        <h2 class="text-2xl font-semibold mb-6">Contáctanos</h2>
        <?php if($mensaje): ?>
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>
        <form method="POST" class="bg-white rounded-lg shadow p-6 max-w-lg mx-auto">
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="nombre">Nombre</label>
                <input class="w-full border border-gray-300 rounded px-3 py-2" type="text" name="nombre" id="nombre" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="email">Email</label>
                <input class="w-full border border-gray-300 rounded px-3 py-2" type="email" name="email" id="email" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-semibold" for="mensaje">Mensaje</label>
                <textarea class="w-full border border-gray-300 rounded px-3 py-2" name="mensaje" id="mensaje" required></textarea>
            </div>
            <button class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800" type="submit">Enviar</button>
        </form>
    </main>
    <footer class="bg-white shadow mt-10">
        <div class="container mx-auto px-4 py-6 text-center text-gray-500">
            &copy; <?php echo date('Y'); ?> Bienes Raíces. Todos los derechos reservados.
        </div>
    </footer>
</body>
</html>
