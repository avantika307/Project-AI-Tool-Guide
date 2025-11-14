<?php
// Change these as per your database setup
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "srushti";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $emailID = trim($_POST['emailID']);
    $passwd = $_POST['password'];
    $confirmPassword = $_POST['conformPassword'];

    if (empty($name) || empty($emailID) || empty($passwd) || empty($confirmPassword)) {
        $message = "Please fill all fields.";
    } elseif ($passwd !== $confirmPassword) {
        $message = "Passwords do not match.";
    } else {
        // Check for existing email
        $sql = "SELECT * FROM usersignup WHERE emailID = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $emailID);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $message = "Email already registered.";
        } else {
            // Hash password
            $hashPasswd = password_hash($passwd, PASSWORD_DEFAULT);

            // Insert new user
            $sql = "INSERT INTO usersignup (Name, emailID, password) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sss", $name, $emailID, $hashPasswd);

            if (mysqli_stmt_execute($stmt)) {
                $message = "Signup successful!";
            } else {
                $message = "Signup failed. Try again.";
            }
        }
        mysqli_stmt_close($stmt);
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Signup</title>
    <style>
        /* Background video */
        #backgroundVideo {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            height: 100vh;
            object-fit: cover;
            z-index: -1; 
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

        body {
            margin: 0;
            padding: 0;
            background: #000;
            font-family: Arial, sans-serif;
            color: white;
        }

        /* Form styling */
        .signup-form {
            width: 360px;
            margin: 100px auto;
            padding: 25px;
            background: rgba(31, 125, 83,0.8);
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
            position: relative;
            z-index: 1;
        }
        .signup-form h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        .signup-form input[type="text"],
        .signup-form input[type="email"],
        .signup-form input[type="password"] {
            width: 100%;
            padding: 8px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .signup-form button {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .signup-form button:hover {
            background-color: #45a049;
        }
        .message {
            text-align: center;
            margin-top: 15px;
            font-weight: bold;
            color: yellow;
        }
    </style>
</head>
<body>
    <!-- Background Video -->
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

    <!-- Signup Form -->
    <div class="signup-form">
        <h1>User Signup</h1>
        <form method="post" action="">
            <label>Name</label>
            <input type="text" name="name" required>

            <label>Email ID</label>
            <input type="email" name="emailID" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Confirm Password</label>
            <input type="password" name="conformPassword" required>

            <br><br>
            <button type="submit">Signup</button>
        </form>

        <!-- Message display -->
        <?php if (!empty($message)): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>
    </div>
</body>
</html>
