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

// Handle feedback form submission if applicable
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["fname"], $_POST["lname"], $_POST["subject"])) {
    $name = $conn->real_escape_string($_POST["fname"]);
    $email = $conn->real_escape_string($_POST["lname"]);
    $feedback = $conn->real_escape_string($_POST["subject"]);

    $sql = "INSERT INTO feedbackform (emailId, feedback) VALUES ('$email', '$feedback')";
    if (!$conn->query($sql)) {
        echo "<script>alert('Error submitting feedback: " . $conn->error . "');</script>";
    }
}

// Handle rating form submission if applicable
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["rating"])) {
    $rating = (int)$_POST["rating"];
    $sql = "INSERT INTO rating (rating) VALUES ('$rating')";
    if (!$conn->query($sql)) {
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
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: black;
      color: white;
      text-align: center;
    }


     .logo{
            margin-top:100px;
	          height:200px;
            width:200px;
            padding-right:43%; 	

	}
    /* Hero Section */
    .hero {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 80px 20px 40px;
    }
    .hero img {
      width: 200px;
      height: auto;
      border-radius: 20px;
      box-shadow: 0 5px 15px rgba(255,255,255,0.6);
      background: white;
      padding: 10px;
    }
    .hero h1 {
      margin-top: 20px;
      font-size: 3rem;
      text-shadow: 2px 2px 12px #4285F4;
      color: #00C6FF;
    }
    .hero p {
      font-size: 1.2rem;
      margin-top: 10px;
      color: white;
    }

    /* FAQ / Info Section */
    .faq {
      max-width: 800px;
      margin: 30px auto;
      text-align: left;
      padding: 0 20px;
    }
    details {
      background: white;
      margin: 10px 0;
      padding: 15px 20px;
      border-radius: 12px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.5);
      transition: transform 0.2s;
      cursor: pointer;
    }
    details:hover {
      transform: scale(1.02);
    }
    summary {
      font-size: 1.2rem;
      font-weight: bold;
      color: blue;
      cursor: pointer;
      list-style: none;
      display: flex;
      align-items: center;
    }
    summary::before {
      content: "▶";
      margin-right: 10px;
      font-size: 1rem;
      transition: transform 0.3s ease;
      color: white;
    }
    details[open] summary::before {
      transform: rotate(90deg);
    }
    details p, details a {
      margin-top: 10px;
      color:black;
      font-size: 1rem;
    }

    /* Cards Section */
    .spotlight {
      display: flex;
      justify-content: center;
      align-items: flex-start;
      gap: 25px;
      margin: 40px;
      flex-wrap: wrap;
    }
    .card {
      width: 250px;
      background: white;
      color: white;
      border-radius: 20px;
      padding: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.5);
      transition: transform 0.3s;
    }
    .card:hover {
      transform: scale(1.05);
    }
    .card img {
      width: 100%;
      height: 200px;
      border-radius: 15px;
      object-fit: contain;
      background: #f5f5f5;
    }
    .card h3 {
      margin-top: 15px;
      font-size: 1.3rem;
    }
    .card a {
      display: block;
      margin-top: 10px;
      color: black;
      text-decoration: none;
      font-weight: bold;
    }
    .card a:hover {
      text-decoration: underline;
    }

    /* Try Now Button */
    .try-btn {
      display: inline-block;
      margin: 20px auto;
      padding: 12px 30px;
      background: linear-gradient(90deg, #00C6FF, #0072FF);
      color: white;
      font-size: 1.3rem;
      border-radius: 30px;
      text-decoration: none;
      font-weight: bold;
      box-shadow: 0 4px 12px rgba(0,0,0,0.5);
      transition: transform 0.3s, background 0.3s;
    }
    .try-btn:hover {
      transform: scale(1.08);
      background: linear-gradient(90deg, #0072FF, #00C6FF);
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
<div><img src="Gemini.jpg" width="300px" class="logo" >
    </div>
    <div>
    <h1 class="logoName">Gemini</h1>
    </div>



    <!-- Info Section -->
  <div class="faq">
    <details open>
      <summary>🧠 What is Gemini?</summary>
      <p>Gemini is Google’s advanced multimodal AI model, designed to understand text, images, audio, and more, enabling a wide range of powerful applications.</p>
    </details>

    <details>
      <summary>⚙️ Features</summary>
      <p>Natural conversation, multimodal reasoning, code generation, language translation, summarization, and more.</p>
    </details>

    <details>
      <summary>✅ Advantages</summary>
      <p>Deep integration with Google products, cutting-edge AI performance, and strong research backing.</p>
    </details>

    <details>
      <summary>⚠️ Limitations</summary>
      <p>Some features may not be available in all regions, and free access can be limited.</p>
    </details>

    <details>
      <summary>🎥 Learn More</summary>
      <p><a href="https://www.youtube.com/watch?v=zj7Z7xP7Y1M" target="_blank">Introduction to Gemini (YouTube)</a></p>
    </details>

    <details>
      <summary>📌 Use Cases</summary>
      <p>Research assistance, creative content generation, coding help, productivity tools, and multimodal reasoning tasks.</p>
    </details>

    <details>
      <summary>💰 Pricing</summary>
      <p>Basic access is free with limits. Gemini Advanced is available via Google One subscription for enhanced features and capabilities.</p>
    </details>

    <details>
      <summary>🚀 Getting Started</summary>
      <p>1. Sign in with Google<br>2. Access Gemini via web or mobile<br>3. Explore advanced features with Gemini Advanced.</p>
    </details>

    <details>
      <summary>🔄 Alternatives</summary>
      <p>ChatGPT, Claude, Perplexity AI, and Microsoft Copilot.</p>
    </details>
  </div>

  <!-- Try Now Button -->
  <a href="https://gemini.google.com" class="try-btn" target="_blank">🚀 Try Now</a>

  <!-- Cards Section -->
  <div class="spotlight">
    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Chat Support">
      <h3>💬 Smart Chat</h3>
      <a href="https://gemini.google.com" target="_blank">Try</a>
    </div>

    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/3208/3208676.png" alt="Summarizer">
      <h3>📚 Summarizer</h3>
      <a href="https://gemini.google.com" target="_blank">Use</a>
    </div>

    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/2721/2721299.png" alt="Coding Help">
      <h3>👨‍💻 Coding Help</h3>
      <a href="https://gemini.google.com" target="_blank">Explore</a>
    </div>

    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/3132/3132693.png" alt="Research">
      <h3>🔬 Research Assistant</h3>
      <a href="https://gemini.google.com" target="_blank">Discover</a>
    </div>
  </div>

    
  </div>
</body>
</html>