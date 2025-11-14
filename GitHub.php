<?php
// Database connection info
$host = "localhost";
$user = "root";
$password = "";
$database = "srushti";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle feedback form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["fname"], $_POST["lname"], $_POST["subject"])) {
    $name = $conn->real_escape_string($_POST["fname"]);
    $email = $conn->real_escape_string($_POST["lname"]);
    $feedback = $conn->real_escape_string($_POST["subject"]);

    $insert = "INSERT INTO feedbackform (emailId, feedback) VALUES ('$email', '$feedback')";
    if ($conn->query($insert) === TRUE) {
        echo "<script>alert('Thank you for your feedback!');</script>";
    } else {
        echo "<script>alert('Error submitting feedback: " . $conn->error . "');</script>";
    }
}

// Handle rating form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["rating"]) && !isset($_POST["subject"])) {
    $rating = (int)$_POST["rating"];
    $insert = "INSERT INTO rating (rating) VALUES ('$rating')";
    if ($conn->query($insert) === TRUE) {
        echo "<script>alert('Thank you for your rating!');</script>";
    } else {
        echo "<script>alert('Error submitting rating: " . $conn->error . "');</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>AI Tool Guide</title>
  <link rel="stylesheet" href="D:\AI Tool Guide\project\AI Tools\explorePage.css">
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
      background: rgba(39,57,8, 0.8); 
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-family: 'Courier New', Courier, monospace;
      padding: 0;
      position: fixed;
      z-index: 99; /* Above the video */
        top: 0;

    }
    .navbar .brand {
      color: #e0ecf6;
      font-size: 1.5em;
      font-weight: 500;
      padding: 12px 26px;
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
    }
    .content {
      position: relative;
      z-index: 1;
      color: white;
      padding: 40px;
      text-align: center;
    }
    .logo{
            margin-top:100px;
	          height:200px;
            width:200px;
            
	     padding-left:43%; 	
	}

  .logoName{
    text-align: center;
    color: white;
    font-size: 60px;
  }


  .container {
      max-width: 1100px;
      margin: 40px auto;
      padding: 40px 74px;
      display: flex;
      justify-content: space-between;
      background:rgba(31, 125, 83,0.8);
      border-radius: 14px;
      box-shadow: 0 2px 12px rgba(20,60,100,0.08);
      gap: 50px;
      padding-top: 5%;
      color:white;
    }
    
    


     body {
    font-family: Arial, sans-serif;
    background-color: #fdfdfd;
    margin: 0;
    padding: 0;
  }

  .logoName {
    font-size: 48px;
    text-align: center;
    color: #00bfa5;
    animation: glow 2s ease-in-out infinite alternate;
    margin-top: 40px;
  }

  @keyframes glow {
    from {
      text-shadow: 0 0 10px #00bfa5, 0 0 20px #00bfa5;
    }
    to {
      text-shadow: 0 0 20px #00bfa5, 0 0 30px #00bfa5;
    }
  }

  .faq {
    margin: 30px auto;
    max-width: 800px;
    padding: 0 20px;
  }

  details {
    background: #f0f0f0;
    padding: 12px;
    margin-bottom: 12px;
    border-radius: 8px;
    cursor: pointer;
  }

  details summary {
    font-weight: bold;
    font-size: 18px;
  }

  .video-container {
    text-align: center;
    margin: 40px 0;
  }

  .download-btn {
    display: block;
    margin: 30px auto;
    padding: 14px 28px;
    background-color: #0078D7;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 18px;
    text-align: center;
    width: fit-content;
  }

  .download-btn:hover {
    background-color: #005fa3;
  }

  .logoName {
    font-size: 48px;
    text-align: center;
    color: white;
    animation: glow 2s ease-in-out infinite alternate;
    margin-top: 40px;
  }

  

  .faq {
    margin: 30px auto;
    max-width: 800px;
    padding: 0 20px;
  }

  details {
    background: #f0f0f0;
    padding: 12px;
    margin-bottom: 12px;
    border-radius: 8px;
    cursor: pointer;
  }

  details summary {
    font-weight: bold;
    font-size: 18px;
  }

  .video-container {
    text-align: center;
    margin: 40px 0;
  }

  .download-btn {
    display: block;
    margin: 30px auto;
    padding: 14px 28px;
    background-color: #6200ea;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 18px;
    text-align: center;
    width: fit-content;
  }

  .download-btn:hover {
    background-color: #4500b0;
  }

  .container {
    max-width: 900px;
    margin: auto;
    padding: 20px;
  }

.info-wrapper {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  justify-content: center;
}

.info-card {
  width: 310px;
  background: linear-gradient(135deg, #e1e9ff, #f5f8ff);
  border-left: 6px solid #5a8dee;
  border-radius: 15px;
  padding: 20px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  transition: transform 0.3s ease;
}

.info-card:hover {
  transform: translateY(-5px);
}

.info-card h3 {
  margin-top: 0;
  font-size: 1.1rem;
  color: #08235a;
}

.info-card a {
  color: #0556fa;
  text-decoration: none;
}

.info-card a:hover {
  text-decoration: underline;
}
/* Wrapper for all cards → centers them */
.info-wrapper {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;   /* center horizontally */
  align-items: center;       /* center vertically */
  gap: 20px;                 /* space between cards */
  min-height: 100vh;         /* take full screen height */
}

/* Card design */
.info-card {
  width: 300px;
  background: #ffffffdd;
  border-radius: 15px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
  padding: 20px;
  text-align: center;
  border-left: 6px solid #5a8dee;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  backdrop-filter: blur(5px);
}

/* Hover effect */
.info-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 8px 18px rgba(0, 0, 0, 0.3);
}

/* Heading inside card */
.info-card h3 {
  margin-top: 0;
  color: #102a78;
  font-size: 1.2rem;
}

/* Links */
.info-card a {
  color: #095cfb;
  text-decoration: none;
}

.info-card a:hover {
  text-decoration: underline;
}

</style>
</head>
<body>
  <video autoplay muted loop id="backgroundVideo">
<source src="3129977-uhd_3840_2160_30fps.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
  <div class="navbar">
    <div class="brand">IntelliListAI</div>
    <div class="navbar-links">
          <a href="ExploreAItools.php">Explore Tools</a>
      <a href="mainPage.php">Home</a>
      <a href="#">Logout</a>
      
    </div>
    </div>

  </div>

  <div>
<div><img src="GitHub.jpg" width="300px" class="logo" >
    </div>
    <div>
    <h1 class="logoName">GitHub</h1>
    </div>



   <!-- Info cards (same layout style as ChatGPT page) -->
  <div class="info-wrapper">
    <div class="info-card">
      <h3>💡 What is GitHub?</h3>
      <p>GitHub is a developer platform for hosting Git repositories, collaborating on code, tracking issues, reviewing changes, and automating workflows with CI/CD. It powers open-source and private projects at every scale.</p>
    </div>

    

    <div class="info-card">
      <h3>📌 Common Uses</h3>
      <p>Version control, team collaboration, open-source contributions, release management, automated testing/deployments, documentation, and portfolio hosting.</p>
    </div>

    <div class="info-card">
      <h3>✅ Advantages</h3>
      <p>Massive community & ecosystem, seamless collaboration, powerful automation, robust security features, and great integrations with IDEs & cloud providers.</p>
    </div>

    

    <div class="info-card">
      <h3>🔐 Privacy & Security</h3>
      <p>Repositories can be public or private. Review organization permissions, secret management, and security settings. Enable 2FA and branch protection rules for safety.</p>
    </div>
  </div>

  <!-- FAQ (mirrors ChatGPT page style) -->
  <div class="faq">
    <details>
      <summary>🧠 What is GitHub used for?</summary>
      <p>Hosting code, collaborating with teams, tracking issues, reviewing changes, and automating builds/tests/deployments.</p>
    </details>
    <details>
      <summary>⚙️ What are the core features?</summary>
      <p>Repos, pull requests, code review, Actions (CI/CD), Issues, Projects, Wikis, Discussions, and security tools.</p>
    </details>
    <details>
      <summary>✅ Why choose GitHub?</summary>
      <p>Best-in-class collaboration, huge ecosystem, built-in CI/CD, and strong integrations with popular tooling.</p>
    </details>
    <details>
      <summary>⚠️ Any limitations?</summary>
      <p>Some advanced features are paid, requires Git knowledge, and needs internet access for remote collaboration.</p>
    </details>
    <details>
      <summary>🔐 How to keep projects secure?</summary>
      <p>Use private repos when needed, enable 2FA, configure branch protections, scan for vulnerabilities, and manage secrets properly.</p>
    </details>
  </div>

  


  <video autoplay muted loop id="backgroundVideo">
    <source src="d:\myproject\3129977-uhd_3840_2160_30fps.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>

  <div class="info-wrapper">
    <!-- GitHub Title -->
    <div class="info-card">
      <h2>🐙 GitHub for Beginners</h2>
    </div>

    <!-- YouTube Video -->
    <div class="info-card">
      <iframe src="https://www.youtube.com/embed/w3jLJU7DT5E" 
              title="How GitHub Works" 
              allowfullscreen>
      </iframe>
    </div>

    <!-- Download Button -->
    <div class="info-card">
      <a class="download-btn" href="https://desktop.github.com/" target="_blank">⬇️ Download GitHub App</a>
    </div>
  </div>
    
  </div>
</body>
</html>