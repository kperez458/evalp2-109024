<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Principal</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex flex-col items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-lg w-96 text-center">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Panel Principal</h2>
        <p class="mb-6 text-gray-600">Selecciona un módulo:</p>
        <div class="flex flex-col gap-3">
            <a href="figuras.php" class="bg-green-500 text-white py-2 rounded hover:bg-green-600 transition">Cálculo de Figuras</a>
            <a href="triangulos.php" class="bg-indigo-500 text-white py-2 rounded hover:bg-indigo-600 transition">Clasificación de Triángulos</a>
            <a href="logout.php" class="bg-red-500 text-white py-2 rounded hover:bg-red-600 transition">Cerrar Sesión</a>
        </div>
    </div>
</body>
</html>
