<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sign up — Employees Dashboard</title>
  <link rel="stylesheet" href="./styles.css">
</head>
<body>
  <main class="container">
    <section class="left-panel">
      <div class="brand">
        <div class="logo">Employees&nbsp;<span>Dashboard</span></div>
      </div>
      <h1>Create an admin account</h1>
      <p class="lead">Add an administrator to manage employees. Provide contact details and profile info below.</p>
    </section>

    <aside class="right-panel">
      <div class="card">
        <h2>Sign up</h2>
        <p class="muted">Already have an account? <a href="./login.php">Sign in</a></p>

        <form class="sign-form" action="#" method="post">
          <label class="sr-only">Name
            <input type="text" name="name" placeholder="Full name" required>
          </label>

          <label class="sr-only">Email
            <input type="email" name="email" placeholder="Email" required>
          </label>

          <label class="sr-only">Phone
            <input type="tel" name="phone" placeholder="Phone number" required>
          </label>

          <label class="sr-only">Location
            <input type="text" name="location" placeholder="City, Country" required>
          </label>

          <label class="sr-only">Occupation
            <input type="text" name="occupation" placeholder="Occupation" required>
          </label>

          <label class="sr-only">Hobbies
            <textarea name="hobbies" placeholder="Hobbies (comma separated)"></textarea>
          </label>

          <label class="sr-only">Password
            <input type="password" name="password" placeholder="Password" required>
          </label>

          <label class="sr-only">Confirm Password
            <input type="password" name="password_confirm" placeholder="Confirm password" required>
          </label>

          <button class="btn-primary" type="submit">Create account</button>
        </form>
      </div>
    </aside>
  </main>
</body>
</html>