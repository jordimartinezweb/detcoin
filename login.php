<?php

include 'includes/db.php';
include 'partials/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conexion->prepare("SELECT id, nombre, password FROM usuarios WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows === 1) {
        $u = $res->fetch_assoc();
        if (password_verify($password, $u['password'])) {
            $_SESSION['usuario_id'] = $u['id'];
            $_SESSION['usuario_nombre'] = $u['nombre'];
            header("Location: index.php");
            exit;
        }
    }

    $error = "Email o contraseña incorrectos.";
}
?>

<section class="card">
  <h1>Iniciar sesión</h1>

  <?php if ($error): ?>
    <div class="alert"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <form method="POST" class="form">
    <label>Email</label>
    <input type="email" name="email" required>

    <label>Contraseña</label>
    <input type="password" name="password" required>

    <button type="submit" class="btn">Entrar</button>
  </form>
</section>

<?php include 'partials/footer.php'; ?>
