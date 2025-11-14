<?php
// Start session
session_start();

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$database = "srushti";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST["email"]);
    $password = $conn->real_escape_string($_POST["password"]);

    // Fetch user from DB
    $sql = "SELECT * FROM usersignup WHERE emailId='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        // Compare password (plain text for now; use password_hash later)
        if ($Password === $row['Password']) {
            $_SESSION['loggedin'] = true;
            $_SESSION['email'] = $email;
            

            header("Location: ExploreAItools.php"); // go to explore page
            exit;
        } else {
            echo "<script>alert('Invalid Password');</script>";
        }
    } else {
        echo "<script>alert('No user found with this email');</script>";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>User Login</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      overflow: hidden;
    }
    #backgroundVideo {
      position: fixed;
      top: 0; left: 0;
      width: 100%;
      height: 100vh;
      object-fit: cover;
      z-index: -1;
    }
    .login-box {
      background: rgba(31, 125, 83,0.85);
      padding: 30px;
      border-radius: 12px;
      width: 350px;
      text-align: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.6);
    }
    h2 {
      color: white;
      margin-bottom: 20px;
    }
    input {
      width: 90%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 6px;
      border: none;
    }
    button {
      padding: 12px 24px;
      background: #1F7D53;
      border: none;
      color: white;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }
    button:hover {
      background: #14593a;
    }
    a {
      color: #d1dae6;
      text-decoration: none;
      display: block;
      margin-top: 10px;
    }
    /* Navbar styles */
    .navbar {
      width: 100%;
      background: rgba(39,57,8, 0.9); 
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-family: 'Courier New', Courier, monospace;
      padding: 0;
      position: fixed;
      z-index: 99; 
      top: 0;
    }
    .navbar .brand {
      color: #e0ecf6;
      font-size: 1.5em;
      font-weight: 500;
      padding: 12px 24px;
      letter-spacing: 2px;
    }
    .navbar-links {
      display: flex;
      align-items: center;
      gap: 24px;
      margin-right: 40px;
    }
    .navbar-links a {
      color: #e0ecf6;
      text-decoration: none;
      font-size: 1em;
      transition: color 0.2s;
      padding: 8px 0;
    }
    .navbar-links a:hover {
      color: #b3cce6;
    }
  </style>
</head>
<body>
  <!-- Background video -->
  <video autoplay muted loop id="backgroundVideo">
    <source src="3129977-uhd_3840_2160_30fps.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>

  <!-- Navbar -->
    <div class="navbar">
        <div class="brand">IntelliListAI</div>
        <div class="navbar-links">
            <a href="mainPage.php">Home</a>
        </div>
    </div>
<div class="navbar">
    <div class="brand">IntelliListAI</div>
    <div class="navbar-links">
      <a href="mainPage.php">Home</a>
    </div>
  </div>
<br> <br> <br> <br>


  <!-- Login form -->
  <div class="login-box">
    <h2>User Login</h2>
    <form method="post" action="">
      <input type="email" name="email" placeholder="Enter Email" required><br>
      <input type="password" name="password" placeholder="Enter Password" required><br>
      <button type="submit">Login</button>
    </form>
    <a href="userSignup.php">Don’t have an account? Signup</a>
  </div>
</body>
</html>
