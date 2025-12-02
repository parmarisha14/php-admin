<?php
session_start();
include 'db-conn.php';

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // ✅ Fetch user by email
    $sql = "SELECT * FROM admin_users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // ⚠️ Simple password check (no hashing)
        if ($password === $user['password']) {
            $_SESSION['admin_user'] = $user['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "❌ Invalid Password!";
        }
    } else {
        $error = "❌ Email not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #e3f2fd, #f5f7fa);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      width: 400px;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: all 0.3s ease;
    }
    .login-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    }
    .card-header {
      background: linear-gradient(135deg, #007bff, #00c6ff);
      color: white;
      text-align: center;
      padding: 25px 10px;
    }
    .card-header h3 {
      font-weight: 600;
      margin-bottom: 5px;
    }
    .card-header p {
      font-size: 14px;
      opacity: 0.9;
    }
    .card-body {
      padding: 25px;
    }
    .form-control {
      border-radius: 10px;
      padding: 10px 15px;
      border: 1px solid #ddd;
      transition: border-color 0.2s;
    }
    .form-control:focus {
      border-color: #007bff;
      box-shadow: 0 0 0 0.1rem rgba(0,123,255,0.25);
    }
    .btn-primary {
      width: 100%;
      border-radius: 10px;
      background: linear-gradient(135deg, #007bff, #00c6ff);
      border: none;
      font-weight: 600;
      transition: background 0.3s;
    }
    .btn-primary:hover {
      background: linear-gradient(135deg, #0069d9, #0090e0);
    }
    .text-link {
      text-decoration: none;
      font-weight: 500;
    }
  </style>
</head>
<body>

<div class="login-card">
  <div class="card-header">
    <h3>🔐 Admin Login</h3>
   
  </div>
  <div class="card-body">
    <?php if (isset($error)) echo "<div class='alert alert-danger text-center'>$error</div>"; ?>

    <form method="POST">
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
      </div>
      <button type="submit" name="login" class="btn btn-primary">Login</button>
      <p class="text-center mt-3">
        Don’t have an account?
        <a href="register.php" class="text-link text-primary">Register here</a>
      </p>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
