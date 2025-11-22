<?php
require_once "../config/db.php";
include "../includes/header.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $pass  = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
    $res = $conn->query($sql);

    if ($res && $res->num_rows === 1) {
        $user = $res->fetch_assoc();
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: /canteen/admin/dashboard.php");
        } else {
            header("Location: /canteen/student/index.php");
        }
        exit;
    } else {
        $error = "Invalid email or password";
    }
}
?>

<!-- <div class="auth-wrapper">
  <div class="auth-card">
    <h2 class="fw-bold text-dark mb-3">Canteen Login</h2>
    <?php if ($error): ?>
      <div class="alert alert-danger py-1 small"><?= $error; ?></div>
    <?php endif; ?>
    <form method="post">
      <div class="mb-3">
        <label class="form-label text-secondary">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label text-secondary">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100 mb-2">Login</button>
      <p class="text-secondary small mb-0">
        New student?
        <a href="register.php">Create account</a>
      </p>
      <p class="text-secondary small mt-1">
        Admin demo: <code>admin@canteen.com / admin123</code>
      </p>
    </form>
  </div>
</div>

<?php include "../includes/footer.php"; ?> -->
<div class="login-wrapper">
  <div class="login-card">

      <h2>Canteen Login</h2>

      <form method="POST">

          <label>Email</label>
          <input type="email" name="email" class="form-control mb-3" required>

          <label>Password</label>
          <input type="password" name="password" class="form-control mb-4" required>

          <button type="submit" class="btn btn-primary w-100">Login</button>

      </form>

      <div class="extra-links">
        <p>
          New student? <a href="register.php">Create account</a>
        </p>
        <p class="text-muted small">
          Admin demo: admin@canteen.com / admin123
        </p>
      </div>

  </div>
</div>
