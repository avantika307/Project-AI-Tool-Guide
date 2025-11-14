<?php
// Database connection credentials
$host = "localhost";
$user = "root";
$password = "";
$database = "srushti";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handling feedback form submission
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

// Handling rating form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["rating"]) && !isset($_POST["subject"])) {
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
<div><img src="chatgpt.jpg" width="300px" class="logo" >
    </div>
    <div>
    <h1 class="logoName">ChatGPT</h1>
    </div>



     <!-- Info Cards -->
  <div class="info-wrapper">
    <div class="info-card">
      <h3>💡 What is ChatGPT?</h3>
      <p>ChatGPT is a powerful AI chatbot created by OpenAI that uses natural language processing to chat just like a human...</p>
    </div>

    <div class="info-card">
      <h3>⚙️ Top Features</h3>
      <p>Natural conversation, image generation, file analysis, web search, voice mode, memory, custom GPTs...</p>
    </div>

    <div class="info-card">
      <h3>🎥 Watch & Learn</h3>
      <p>
        <a href="https://www.youtube.com/watch?v=PDw3Uk9dN9k" target="_blank">▶ How to Use ChatGPT (2025)</a><br>
        <a href="https://www.youtube.com/watch?v=p3840QxlYzc" target="_blank">▶ Correct Way to Use ChatGPT</a><br>
        <a href="https://www.youtube.com/watch?v=t9d4w-qol7Y" target="_blank">▶ Solo Entrepreneur Use Case</a><br>
      </p>
    </div>

    <!-- ✅ New Info Cards -->
    <div class="info-card">
      <h3>✅ Advantages</h3>
      <p>Fast responses, versatile use cases, creative ideas, and learning support.</p>
    </div>

    <div class="info-card">
      <h3>⚠️ Limitations</h3>
      <p>Sometimes gives wrong answers, may be biased, and requires internet access.</p>
    </div>

    <div class="info-card">
      <h3>🔐 Privacy & Safety</h3>
      <p>Your chats may be used for training. Review OpenAI’s privacy policy before sharing sensitive info.</p>
    </div>

    <div class="info-card">
      <h3>🌍 Real-World Uses</h3>
      <p>Used for coding help, business automation, customer support, personal tutoring, and more.</p>
    </div>
  </div>

  <!-- FAQ -->
  <div class="faq">
    <details>
      <summary>🧠 What is ChatGPT used for?</summary>
      <p>ChatGPT helps with writing, coding, tutoring, brainstorming, translation, and more.</p>
    </details>
    <details>
      <summary>⚙️ What are its features?</summary>
      <p>Natural conversation, image generation, file analysis, voice mode, web search...</p>
    </details>
    <details>
      <summary>✅ Advantages</summary>
      <p>Fast responses, versatile use cases, cross-platform access, and creative support.</p>
    </details>
  </div>

  <!-- Video -->
  <div class="video-container">
    <iframe width="560" height="315" src="https://www.youtube.com/embed/Gaf_jCnA6mc" 
      title="ChatGPT Tutorial" frameborder="0" allowfullscreen></iframe>
  </div>

  <!-- Download Button -->
  <a class="download-btn" href="https://chatgpt.com/download" target="_blank">⬇ Download ChatGPT App</a>

  </div>
</body>
</html>