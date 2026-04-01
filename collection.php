<?php
session_start();
include("db_connect.php");
include("account_icon.php");

if ($_SESSION['role'] !== 'admin') 
{
  die("Access denied");
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .modal {
      display: none;
      position: fixed;
      z-index: 999;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background-color: rgba(0,0,0,0.6);
    }

    .modal-content {
      background-color: #222;
      color: #fff;
      margin: 15% auto;
      padding: 20px;
      border-radius: 8px;
      width: 300px;
      text-align: center;
    }

    .modal-content button {
      margin: 10px;
      padding: 10px;
      border: none;
      border-radius: 4px;
      background-color: #e50914;
      color: white;
      cursor: pointer;
    }

    .toast.show {
      visibility: visible;
      animation: fadein 0.5s, fadeout 0.5s 2.5s;
    }

    @keyframes fadein {
      from {bottom: 0; opacity: 0;}
      to {bottom: 30px; opacity: 1;}
    }

    @keyframes fadeout {
      from {bottom: 30px; opacity: 1;}
      to {bottom: 0; opacity: 0;}
    }

    .dashboard-container {
    flex: 1;
    background-color: #222;
    padding: 30px;
    border-radius: 8px;
    width: 80%;
    margin: auto;
    color: #fff;
  }

    .toast {
      visibility: hidden;
      min-width: 300px;
      background-color: #1e1e1e; 
      color: yellow;
      border: 1px solid #444;
      box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
      text-align: center;
      border-radius: 8px;
      padding: 16px;
      position: fixed;
      z-index: 999;
      bottom: 30px;
      left: 50%;
      transform: translateX(-50%);
      font-size: 1em;
      font-family: 'Segoe UI', sans-serif;
    }

    .video-card {
      background-color: #333;
      padding: 20px;
      margin: 20px 0;
      border-radius: 8px;
    }

    .video-card h3 {
      margin-bottom: 10px;
      color: #ff4c4c;
    }

    .video-card video {
      width: 100%;
      margin-bottom: 10px;
      border-radius: 4px;
    }

    .video-card form {
      margin-bottom: 10px;
    }

    .video-card textarea,
    .video-card input[type="text"],
    .video-card select {
      width: 100%;
      padding: 8px;
      margin: 5px 0;
      border: none;
      border-radius: 4px;
      background-color: #444;
      color: #fff;
    }

    .video-card button {
      background-color: #e50914;
      color: white;
      padding: 10px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    .video-card button:hover {
      background-color: #c40812;
    }

    .upload-form {
      margin-bottom: 40px;
    }

    .upload-form input,
    .upload-form textarea {
      background-color: #2c2c2c;
      color: #fff;
    }

    .social-icon {
    width: 32px;
    height: 32px;
    margin: 0 10px;
    border-radius: 50px;
    transition: transform 0.3s ease;
    }

    .social-icon:hover {
      transform: scale(1.2);
    }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <h2>Admin Dashboard</h2>

    <!-- Upload Form -->
    <form class="upload-form" action="upload.php" method="POST" enctype="multipart/form-data" onsubmit="event.preventDefault(); showModal('Upload this video?', this)">
      <input type="text" name="title" placeholder="Anime Title" required>
      <textarea name="description" placeholder="Description"></textarea>
      <input type="file" name="video" accept="video/mp4" required>
      <button type="submit">Upload</button>
    </form>
  <div class="admin-register-prompt">
    <p>
      🍙🍙 <strong>Create New Admin Account!</strong> 🍙🍙<br>
      <a href="register_admin.html" class="link-button">Register HEREEE!!</a><br>
      🍙🍙 <strong>Go Back To Login Page!</strong> 🍙🍙<br>
      <a href="login.html" class="link-button">Login!</a>
    </p>
  </div>

    <!-- List of uploaded videos with preview, update, delete -->
    <?php
    $result = $conn->query("SELECT * FROM videos");

    while ($row = $result->fetch_assoc()) 
    {
      echo "<div class='video-card'>
        <h3>{$row['title']}</h3>
        <video controls>
          <source src='uploads/{$row['filename']}' type='video/mp4'>
          Your browser does not support the video tag.
        </video>
        <form onsubmit=\"event.preventDefault(); showModal('Update this video?', this)\" action='update.php' method='POST'>
          <input type='hidden' name='id' value='{$row['id']}'>
          <input type='text' name='title' value='{$row['title']}'>
          <textarea name='description'>{$row['description']}</textarea>
          <button type='submit'>Update Title and Description</button>
        </form>
        <form onsubmit=\"event.preventDefault(); showModal('Delete this video?', this)\" action='delete.php' method='POST'>
          <input type='hidden' name='id' value='{$row['id']}'>
          <button type='submit'>Delete Uploaded Video</button>
        </form>
      </div>";
    }
    ?>
  </div>

  <div id="confirmModal" class="modal">
    <div class="modal-content">
      <p id="confirmText">Are you sure?</p>
      <button onclick="proceedAction()">Yes</button>
      <button onclick="closeModal()">Cancel</button>
    </div>
  </div>
  <script>
    let currentForm = null;

    function showModal(message, form) 
    {
      document.getElementById("confirmText").innerText = message;
      document.getElementById("confirmModal").style.display = "block";
      currentForm = form;
    }

    function closeModal() 
    {
      document.getElementById("confirmModal").style.display = "none";
      currentForm = null;
    }

    function proceedAction() 
    {
      if (currentForm) currentForm.submit();
      closeModal();
    }
  </script>

  <div id="toast" class="toast">
  <img id="toastIcon" src="" alt="icon" style="width:32px; height:32px; border-radius:50px; vertical-align:middle; margin-right:8px;">
  <span id="toastMessage"></span>
</div>

<script>
window.onload = function() 
{
  <?php
  if (isset($_GET['upload']) && $_GET['upload'] === 'success') {
    echo "showToast('Video uploaded successfully!', 'icons/kura.png');";
  }
  if (isset($_GET['update']) && $_GET['update'] === 'success') {
    echo "showToast('Video updated successfully!', 'icons/kura.png');";
  }
  if (isset($_GET['delete']) && $_GET['delete'] === 'success') {
    echo "showToast('Video deleted successfully!', 'icons/kura.png');";
  }
  ?>
};
</script>
  <script>
    function showToast(message, iconPath = '') 
    {
      const toast = document.getElementById("toast");
      const icon = document.getElementById("toastIcon");
      const text = document.getElementById("toastMessage");

      icon.src = iconPath;
      icon.style.display = iconPath ? 'inline-block' : 'none';
      text.innerText = message;

      toast.className = "toast show";
      setTimeout(() => {
        toast.className = toast.className.replace("show", "");
      }, 3000);
    }
  </script>

  <script>
  function toggleAccountMenu() 
  {
    const menu = document.getElementById("accountMenu");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
  }
</script>

<footer class="site-footer">
  <div class="footer-content">
    <p>© 2025 ANiWeb. All rights reserved.</p>
    <p>@Contact to admin FRIEREN-CHAN, ANYA-CHAN, AND DOMO-KUN</p>
    <div class="social-links">
      <a href="https://frieren.com" target="_blank">
        <img src="icons/frieren.png" alt="FRIEREN-CHAN" class="social-icon" >
      </a>
      <a href="https://anya.com" target="_blank">
        <img src="icons/anya.png" alt="ANYA-CHAN" class="social-icon">
      </a>
      <a href="https://domo.com" target="_blank">
        <img src="icons/domo.png" alt="DOMO-KUN" class="social-icon">
      </a>
    </div>
  </div>
</footer>
</body>
</html>