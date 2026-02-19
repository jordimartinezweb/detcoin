<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DetCoin</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header class="header">
    <div class="header__brand">
        <a href="index.php" class="brand">DetCoin</a>
    </div>

    <nav class="nav">
  <a href="index.php">Inicio</a>
  <a href="lista_criptos.php">Criptomonedas</a>
  

  <?php if (isset($_SESSION['usuario_id'])): ?>
      <span class="user"><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></span>
      <a href="logout.php">Salir</a>
  <?php else: ?>
      <a href="login.php">Login</a>
      <a href="registro.php">Registro</a>
  <?php endif; ?>
</nav>

</header>

<main class="contenedor">
