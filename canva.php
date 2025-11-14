<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "";
$database = "srushti";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// जर feedback form सबमिट झाला
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["fname"], $_POST["lname"], $_POST["subject"])) {
    $name = $conn->real_escape_string($_POST["fname"]);
    $email = $conn->real_escape_string($_POST["lname"]);
    $feedback = $conn->real_escape_string($_POST["subject"]);

    $sql = "INSERT INTO feedbackform (emailId, feedback) VALUES ('$email', '$feedback')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Thank you for your feedback!');</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}

// जर rating form सबमिट झाला
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["rating"])) {
    $rating = (int)$_POST["rating"];
    $sql = "INSERT INTO rating (rating) VALUES ('$rating')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Thank you for your rating!');</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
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

    /* Square Info Boxes */
    .info-box {
      border: 2px solid #ddd;
      border-radius: 12px;
      padding: 15px;
      margin: 15px 0;
      background: rgba(255, 255, 255, 0.9);
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .info-box summary {
      font-weight: bold;
      cursor: pointer;
      font-size: 1.1em;
    }

    /* YouTube video styling */
    .video-box {
      display: flex;
      justify-content: center;
      margin: 20px 0;
    }

    .video-box iframe {
      width: 80%;
      height: 400px;
      border-radius: 12px;
      border: none;
    }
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
    background-color: black;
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

  <!-- Tool Logo + Name -->
  <div>
    <div><img src="canva.jpg" width="300px" class="logo"></div>
    <div><h1 class="logoName">Canva</h1></div>
  </div>

  <!-- Info Section with Square Boxes -->
  <div class="faq">
    <div class="info-box">
      <details open>
        <summary>ℹ️ About Canva</summary>
        <p>Canva is a user-friendly design platform that allows users to create professional graphics, presentations, posters, documents, and videos with drag-and-drop tools and customizable templates.</p>
      </details>
    </div>

    <div class="info-box">
      <details>
        <summary>🎨 What is Canva?</summary>
        <p>Canva helps individuals and teams design visually appealing content without requiring advanced design skills. It includes templates for social media, presentations, marketing, and branding.</p>
      </details>
    </div>

    <div class="info-box">
      <details>
        <summary>⚙️ Features</summary>
        <p>Thousands of templates, AI-powered design tools, free stock photos & videos, background remover, real-time collaboration, brand kits, and easy export options.</p>
      </details>
    </div>

    <div class="info-box">
      <details>
        <summary>✅ Advantages</summary>
        <p>Beginner-friendly, free version available, collaborative editing, wide range of templates, integrates with social media & cloud platforms.</p>
      </details>
    </div>

    <div class="info-box">
      <details>
        <summary>⚠️ Limitations</summary>
        <p>Free version has limited features, premium stock images/videos require paid plan, advanced editing tools may feel restricted for professionals.</p>
      </details>
    </div>

    <div class="info-box">
      <details>
        <summary>🔐 Privacy Concerns</summary>
        <p>Canva stores uploaded files and user data on its servers. Users should check Canva’s privacy policy to ensure compliance for professional/business use.</p>
      </details>
    </div>

    <div class="info-box">
      <details>
        <summary>🎥 Learn More (Videos)</summary>
        <ul>
          <li><a href="https://www.youtube.com/watch?v=9mmyy9JrYzM" target="_blank">Canva Beginner Tutorial</a></li>
          <li><a href="https://www.youtube.com/watch?v=IZxOljA7lXc" target="_blank">Top Canva Features</a></li>
          <li><a href="https://www.youtube.com/watch?v=htU8mu_yNhE" target="_blank">Canva for Teams</a></li>
        </ul>
</div>
<!-- Canva Highlights Section -->
<section class="highlights">
  <h2>✨ Canva Highlights</h2>
  <div class="highlight-container">
    
    <div class="highlight-card">
      <h3>🎨 Easy Design</h3>
      <p>Create stunning designs without needing expert skills.</p>
    </div>

    <div class="highlight-card">
      <h3>📂 Templates</h3>
      <p>Access thousands of ready-to-use professional templates.</p>
    </div>

    <div class="highlight-card">
      <h3>🤝 Collaboration</h3>
      <p>Work together in real-time with your team or friends.</p>
    </div>

    <div class="highlight-card">
      <h3>🌍 Accessible</h3>
      <p>Use Canva anytime, anywhere on desktop or mobile.</p>
    </div>

  
</section>

<style>
.highlights {
  text-align: center;
  padding: 50px 20px;
  background-color: white;
}
.highlights h2 {
  font-size: 2rem;
  margin-bottom: 30px;
  color: #2d2f36;
}
.highlight-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 20px;
  max-width: 1000px;
  margin: auto;
}
.highlight-card {
  background: white;
  padding: 20px;
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.highlight-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
.highlight-card h3 {
  font-size: 1.3rem;
  margin-bottom: 10px;
  color: #0a66c2;
}
.highlight-card p {
  font-size: 0.95rem;
  color: #555;
}
</style>



      </details>
    </div>
  </div>

  <!-- Button Section -->
  <div style="display: flex; justify-content: center; gap: 20px; margin-top: 40px; margin-bottom: 40px;">
    <a class="download-btn" href="https://www.canva.com" target="_blank">🎨 Try Canva</a>
  </div>
</body>
</html>