<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sign in — Bootstrap Brain</title>
  <link rel="stylesheet" href="./css/styles.css">
  <link rel="stylesheet" href="./css/login.css">
  <link rel="shortcut icon" href="./images/emp-icon.png" type="image/x-icon">
</head>
<body>
  <main class="container">
    <section class="left-panel">
      <div class="brand">
        <div class="logo">Employees&nbsp;<span>Dashboard</span></div>
      </div>
    <h1>Manage your team and records in one place.</h1>
    <p class="lead">Centralize employee profiles, attendance, and performance in a secure, easy-to-use dashboard — manage roles, payroll, time off, and reporting so your team stays organized and productive.</p>
    </section>

    <aside class="right-panel">
      <div class="card">
        <h2>Sign in</h2>
        <!-- <p class="muted">Don't have an account? <a href="./signup.php">Sign up</a></p> -->

        <?php
        session_start();

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          $email = $_POST['email'] ?? '';
          $password = $_POST['password'] ?? '';
          $keep_logged_in = isset($_POST['keep_logged_in']);

          if ($email !== 'admin@gmail.com' || $password !== 'admin@123') {
            $error = 'Invalid email or password.';
          } elseif (!$keep_logged_in) {
            $error = 'Please check "Keep me logged in" to proceed.';
          } else {
            $_SESSION['user'] = $email;
            header('Location: index.php');
            exit;
          }
        }
        ?>

        <?php if ($error): ?>
          <div class="error-message" style="color:red; margin-bottom:10px;"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form class="sign-form" action="" method="post">
          <label class="sr-only"><span>Email</span>
          <input type="email" name="email" placeholder="Email"  value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
          </label>

          <label class="sr-only"><span>Password</span>
          <input type="password" name="password" placeholder="Password"  value="<?php echo isset($_POST['password']) ? htmlspecialchars($_POST['password']) : ''; ?>">
          </label>

          <label class="checkbox">
          <input type="checkbox" name="keep_logged_in" <?php echo isset($_POST['keep_logged_in']) ? 'checked' : ''; ?>> Keep me logged in
          </label>

          <button class="btn-primary" type="submit">Log in</button>
        </form>
      </div>
    </aside>

  </main>


  <!-- Footer -->
    <?php
      include_once('./footer.php');
    ?>
</body>
</html>