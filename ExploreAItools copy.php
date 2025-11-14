<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: userlogin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Explore AI Tools</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="navbar">
    <div class="brand">IntelliListAI</div>
    <div class="navbar-links">
      <a href="index.php">Home</a>
      <a href="logout.php">Logout</a>
    </div>
  </div>

  <div class="content">
    <h1>Explore AI Tools</h1>
    <p>Here are some amazing AI tools you can explore!</p>

    <!-- AI tools display -->
    <div class="subjects">
      <div class="subject">Tool 1</div>
      <div class="subject">Tool 2</div>
      <div class="subject">Tool 3</div>
    </div>
  </div>
</body>
</html>
