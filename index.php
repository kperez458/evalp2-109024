<?php
session_start();

$usuario = "admin";
$clave = "1234";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['usuario'];
    $pass = $_POST['clave'];

    if ($user === $usuario && $pass === $clave) {
        $_SESSION['login'] = true;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-lg w-96 text-center">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Inicio de Sesión</h2>
        <form method="POST" class="flex flex-col gap-4">
            <input type="text" name="usuario" placeholder="Usuario" required class="border p-2 rounded focus:ring-2 focus:ring-blue-400">
            <input type="password" name="clave" placeholder="Contraseña" required class="border p-2 rounded focus:ring-2 focus:ring-blue-400">
            <button type="submit" class="bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">Entrar</button>
        </form>
        <?php if ($error): ?>
            <p class="text-red-500 mt-4"><?= $error ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
