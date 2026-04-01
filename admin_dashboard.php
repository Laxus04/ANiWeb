<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Assign default icons based on role
$role = $_SESSION['role'] ?? 'guest';
$username = $_SESSION['username'] ?? 'Guest';

switch ($role) {
  case 'admin':
    $profileImage = 'icons/trinityB.png';
    break;
  case 'user':
    $profileImage = 'icons/cloud.png';
    break;
  default:
    $profileImage = 'icons/domo.png';
}
?>
<div class="account-icon">
  <img src="<?php echo $profileImage; ?>" alt="Account" onclick="toggleAccountMenu()">
  <div id="accountMenu" class="account-menu">
    <p>🍜 Logged in as: <strong><?php echo htmlspecialchars($username); ?></strong></p>
    <p>🍜 Role: <strong><?php echo htmlspecialchars($role); ?></strong></p>
    <a href="login.html">🍜 Logout</a>
  </div>
</div>