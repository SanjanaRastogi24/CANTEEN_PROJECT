<?php
require_once "../config/db.php";
include "../includes/header.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $pass  = md5($_POST['password']);

    $conn->query("INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$pass', 'student')");
    header("Location: login.php");
    exit;
}
?>

<div class="auth-wrapper">
  <div class="auth-card">
    <h2 class="fw-bold text-dark mb-3">Student Registration</h2>
    <form method="post">
      <div class="mb-3">
        <label class="form-label text-secondary">Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label text-secondary">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label text-secondary">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100 mb-2">Register</button>
      <p class="text-secondary small mb-0">
        Already have an account?
        <a href="login.php">Login</a>
      </p>
    </form>
  </div>
</div>

<?php include "../includes/footer.php"; ?>
