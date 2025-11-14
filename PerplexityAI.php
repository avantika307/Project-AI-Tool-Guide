<?php
// Database config
$host = "localhost";
$user = "root";
$password = "";
$database = "srushti";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Handle feedback form submission:
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["fname"], $_POST["lname"], $_POST["subject"])) {
  $name = $conn->real_escape_string($_POST["fname"]);
  $email = $conn->real_escape_string($_POST["lname"]);
  $feedback = $conn->real_escape_string($_POST["subject"]);

  $sql = "INSERT INTO feedbackform (emailId, feedback) VALUES ('$email', '$feedback')";
  if (!$conn->query($sql)) {
    echo "<script>alert('Error: " . $conn->error . "');</script>";
  } else {
    echo "<script>alert('Thank you for your feedback!');</script>";
  }
}

// Handle rating form submission:
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["rating"]) && !isset($_POST["subject"])) {
  $rating = (int)$_POST["rating"];
  $sql = "INSERT INTO rating (rating) VALUES ('$rating')";
  if (!$conn->query($sql)) {
    echo "<script>alert('Error: " . $conn->error . "');</script>";
  } else {
    echo "<script>alert('Thank you for your rating!');</script>";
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
      background: rgba(255, 255, 255, 0.85);
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .info-box summary {
      font-weight: bold;
      cursor: pointer;
      font-size: 1.1em;
    }

    /* CSS-only Fun Facts Rotator */
    .fun-facts {
      position: relative;
      overflow: hidden;
      max-width: 800px;
      margin: 40px auto;
      border-radius: 14px;
      background: white(0,0,0,0.75);
      color: #fff;
      padding: 24px 16px;
      box-shadow: white(0,0,0,0.35);
      text-align: center;
    }
    .fun-facts h2 {
      margin: 0 0 12px;
      font-size: 1.6em;
      color: #00ffcc;
      letter-spacing: .3px;
    }
    .facts {
      position: relative;
      height: 2.4em; /* keeps box height stable */
    }
    .fact {
      position: absolute;
      inset: 0;
      opacity: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0 10px;
      animation: fadeRotate 25s infinite;
    }
    /* Show each fact at different time slices (5 facts => 5 steps) */
    .fact:nth-child(1) { animation-delay: 0s; }
    .fact:nth-child(2) { animation-delay: 5s; }
    .fact:nth-child(3) { animation-delay: 10s; }
    .fact:nth-child(4) { animation-delay: 15s; }
    .fact:nth-child(5) { animation-delay: 20s; }

    @keyframes fadeRotate {
      0%   { opacity: 0; transform: translateY(10px); }
      4%   { opacity: 1; transform: translateY(0); }
      16%  { opacity: 1; transform: translateY(0); }
      20%  { opacity: 0; transform: translateY(-10px); }
      100% { opacity: 0; transform: translateY(-10px); }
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
<div><img src="PerplexityAI.jpg" width="300px" class="logo" >
    </div>
    <div>
    <h1 class="logoName">Perplexity AI</h1>
    </div>



      <!-- Info Section -->
  <div class="faq">
    <div class="info-box">
      <details open>
        <summary>ℹ️ About Perplexity AI</summary>
        <p>Perplexity AI is an AI-powered search and answer engine that combines natural language understanding with real-time web results. It provides accurate, sourced answers to complex queries.</p>
      </details>
    </div>

    <div class="info-box">
      <details>
        <summary>🔎 What is Perplexity AI?</summary>
        <p>Perplexity blends a search engine with a conversational assistant. It gives concise answers with citations, related questions, and research tools.</p>
      </details>
    </div>

    <div class="info-box">
      <details>
        <summary>⚙️ Features</summary>
        <p>Real-time search, cited sources, follow-up Q&A, collections, mobile apps, and a Pro plan with advanced models.</p>
      </details>
    </div>

    <div class="info-box">
      <details>
        <summary>✅ Advantages</summary>
        <p>Fast, transparent answers; reliable citations; helpful for research; clean UI; free for basic use.</p>
      </details>
    </div>

    <div class="info-box">
      <details>
        <summary>⚠️ Limitations</summary>
        <p>Some advanced features are paid; needs internet; output quality depends on available sources.</p>
      </details>
    </div>

    <div class="info-box">
      <details>
        <summary>🔐 Privacy Concerns</summary>
        <p>Queries may be logged. Review privacy settings and policies before sharing sensitive information.</p>
      </details>
    </div>

    <div class="info-box">
      <details>
        <summary>🎥 Learn More (Videos)</summary>
        <ul>
          <li><a href="https://www.youtube.com/watch?v=gVtAjB4mqS8" target="_blank">Perplexity AI Explained</a></li>
          <li><a href="https://www.youtube.com/watch?v=KzWqY_q1tIM" target="_blank">Using Perplexity for Research</a></li>
          <li><a href="https://www.youtube.com/watch?v=2R6pN1qLMpA" target="_blank">Perplexity vs ChatGPT</a></li>
          <li><a href="https://www.youtube.com/watch?v=3TvF4oXpFmM" target="_blank">Smarter AI Searching Tips</a></li>
        </ul>
      </details>
    </div>
  </div>

  <!-- Button -->
  <div style="display: flex; justify-content: center; gap: 20px; margin: 40px 0;">
    <a class="download-btn" href="https://www.perplexity.ai" target="_blank">🔎 Try Perplexity AI</a>
  </div>

  <!-- CSS-only Fun Facts -->
  <div class="fun-facts">
    <h2>✨ Did You Know?</h2>
    <div class="facts" aria-live="polite">
      <div class="fact">Perplexity shows citations with nearly every answer for transparency.</div>
      <div class="fact">You can refine answers by asking follow-up questions instantly.</div>
      <div class="fact">Collections help you save and organize multi-step research.</div>
      <div class="fact">Perplexity Pro unlocks advanced models and larger context.</div>
      <div class="fact">Great for scanning long articles—ask for a sourced summary.</div>
    </div>
  </div>
    
  </div>
</body>
</html>