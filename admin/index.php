<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/db.php';
$sql = "SELECT * FROM propiedades";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración | Bienes Raíces</title>
    <link href="../assets/css/tailwind.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-900">
    <header class="bg-white shadow">
        <div class="container mx-auto px-4 py-6 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-blue-700">Panel de Administración</h1>
            <a href="logout.php" class="text-red-600">Cerrar sesión</a>
        </div>
    </header>
    <main class="container mx-auto px-4 py-10">
        <h2 class="text-2xl font-semibold mb-6">Propiedades</h2>
        <a href="nueva.php" class="mb-4 inline-block bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">Agregar Propiedad</a>
        <table class="min-w-full bg-white rounded shadow">
            <thead>
                <tr>
                    <th class="py-2 px-4">ID</th>
                    <th class="py-2 px-4">Título</th>
                    <th class="py-2 px-4">Precio</th>
                    <th class="py-2 px-4">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td class="py-2 px-4"><?php echo $row['id']; ?></td>
                    <td class="py-2 px-4"><?php echo $row['titulo']; ?></td>
                    <td class="py-2 px-4">$<?php echo number_format($row['precio'], 2); ?> MXN</td>
                    <td class="py-2 px-4">
                        <a href="editar.php?id=<?php echo $row['id']; ?>" class="text-blue-700">Editar</a> |
                        <a href="eliminar.php?id=<?php echo $row['id']; ?>" class="text-red-600" onclick="return confirm('¿Seguro que deseas eliminar esta propiedad?');">Eliminar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
