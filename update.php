<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register for ANiWeb</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body{font-family: Arial, sans-serif; 
          background-color: #111; 
          color: #fff; 
          display: flex; 
          justify-content: center; 
          align-items: center; 
          height: 100vh; }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Register for ANiWeb</h2>
    <form action="register_admin.php" method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <!-- <select name="role" required>
        <option value="" disabled selected>Select Role</option>
        <option value="user">User</option>
        <option value="admin">Admin</option>
      </select> -->
      <label>Role will be automatically set as ADMIN!!!</label>
      <button type="submit">Register</button>
    </form>
    <p style="text-align: center; font-size: 0.9em;">
      Already have an account? <a href="login.html" style="color: #a64cff;">Login</a>
    </p>
  </div>
</body>
</html>