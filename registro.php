<?php
include 'includes/db.php';
include 'partials/header.php';

$errores = [];
$ok = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validaciones básicas
    if ($nombre === '' || mb_strlen($nombre) < 2) $errores[] = "El nombre debe tener al menos 2 caracteres.";
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "El email no es válido.";
    if ($password === '' || strlen($password) < 6) $errores[] = "La contraseña debe tener al menos 6 caracteres.";

    // Si no hay errores, comprobamos si el email ya existe y registramos
    if (!$errores) {
        // ¿Existe ya el email?
        $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows > 0) {
            $errores[] = "Ese email ya está registrado.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt2 = $conexion->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
            $stmt2->bind_param("sss", $nombre, $email, $hash);

            if ($stmt2->execute()) {
                $ok = true;
            } else {
                $errores[] = "Error al registrar. Inténtalo de nuevo.";
            }
        }
    }
}
?>

<section class="card">
  <h1>Registro de usuario</h1>

  <?php if ($ok): ?>
    <p class="muted">✅ Usuario registrado correctamente. Ya puedes iniciar sesión.</p>
  <?php endif; ?>

  <?php if ($errores): ?>
    <div class="alert">
      <strong>Revisa esto:</strong>
      <ul>
        <?php foreach ($errores as $e): ?>
          <li><?php echo htmlspecialchars($e); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="POST" class="form">
    <label>Nombre</label>
    <input type="text" name="nombre" required value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>">

    <label>Email</label>
    <input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">

    <label>Contraseña</label>
    <input type="password" name="password" required>

    <button type="submit" class="btn">Crear cuenta</button>
  </form>
</section>

<?php include 'partials/footer.php'; ?>
