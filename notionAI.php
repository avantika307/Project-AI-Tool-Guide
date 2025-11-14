<?php
// Database credentials
$host = "localhost";
$user = "root";
$password = "";
$database = "srushti";

// Create connection
$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Handle feedback form submission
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

// Handle rating form submission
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
     body {
      margin: 0;
      font-family: Arial, sans-serif;
      color: white;
    }
    .logo{
      padding-right: 43%;
    }
    /* Background Video */
    #backgroundVideo {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -1;
    }
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: black;
      color: white;
      text-align: center;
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
      width: 180px;
      height: auto;
      border-radius: 20px;
      box-shadow: 0 5px 15px rgba(255,255,255,0.6);
    }
    .hero h1 {
      margin-top: 20px;
      font-size: 3rem;
      text-shadow: 2px 2px 12px blue;
      color: skyblue;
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
      color: brown;
      cursor: pointer;
      list-style: none;
      display: flex;
      align-items: center;
      gap: 10px; /* space between arrow and text */
    }
    summary::before {
      content: "▶";
      font-size: 1rem;
      transition: transform 0.3s ease;
      color: black;
    }
    details[open] summary::before {
      transform: rotate(90deg);
    }
    details p, details a {
      margin-top: 10px;
      color: black;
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
      color: black;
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
      color: white;
      text-decoration: none;
      font-weight: bold;
    }
    .card a:hover {
      text-decoration: underline;
    }

    /* Download Button */
    .download-btn {
      display: inline-block;
      margin: 20px auto;
      padding: 12px 25px;
      background: linear-gradient(90deg, skyblue, blue);
      color: white;
      font-size: 1.2rem;
      border-radius: 30px;
      text-decoration: none;
      font-weight: bold;
      box-shadow: 0 4px 12px rgba(0,0,0,0.5);
      transition: transform 0.3s, background 0.3s;
    }
    .download-btn:hover {
      transform: scale(1.08);
      background: linear-gradient(90deg, blue, skyblue);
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
<div><img src="notionAI.jpg" width="300px" class="logo" >
    </div>
    <div>
    <h1 class="logoName">Notion AI</h1>
    </div>



     <!-- Info Section -->
  <div class="faq">
    <details open>
      <summary>🧠 What is Character.AI?</summary>
      <p>Character.AI is a platform where you can chat with AI characters or even create your own. Each character has unique personalities and styles of conversation.</p>
    </details>

    <details>
      <summary>⚙️ Features</summary>
      <p>Create AI characters, chat with popular personalities, role-play, group chats, and customizable responses.</p>
    </details>

    <details>
      <summary>✅ Advantages</summary>
      <p>Fun, creative, highly engaging conversations, and allows users to build unique characters.</p>
    </details>

    <details>
      <summary>⚠️ Limitations</summary>
      <p>Responses may sometimes be inaccurate, limited free access, and occasional downtime due to high demand.</p>
    </details>

    <details>
      <summary>🔐 Privacy Concerns</summary>
      <p>User conversations may be stored for training and moderation. Review Character.AI’s privacy policy before using.</p>
    </details>

    <details>
      <summary>🎥 Learn More (Videos)</summary>
      <p><a href="https://www.youtube.com/watch?v=4Mt1U6X6D4U" target="_blank">What is Character.AI? (YouTube)</a></p>
      <p><a href="https://www.youtube.com/watch?v=QMWfCGwAe1Q" target="_blank">Character.AI Review (YouTube)</a></p>
    </details>

    <details>
      <summary>📌 Use Cases</summary>
      <p>Roleplay with fictional characters, practice languages, brainstorm stories, chat for fun, and create productivity assistants.</p>
    </details>

    <details>
      <summary>💰 Pricing</summary>
      <p>Character.AI is free with limited features. Premium subscription offers faster responses, early access features, and no daily chat limits.</p>
    </details>

    <details>
      <summary>🚀 Getting Started</summary>
      <p>1. Create a free account<br>2. Choose or create a character<br>3. Start chatting!<br>4. Customize and share your characters.</p>
    </details>

    <details>
      <summary>🔄 Alternatives</summary>
      <p>Other AI chat platforms include ChatGPT, NovelAI, Replika, and Notion AI. Each offers different strengths and features.</p>
    </details>

    <details>
      <summary>🛡️ Safety Tips</summary>
      <p>Do not share personal details, avoid sensitive content, and remember AI responses are generated and may not be factual.</p>
    </details>

    <details>
      <summary>📞 Support</summary>
      <p>Visit <a href="https://beta.character.ai" target="_blank">Character.AI official site</a> for help or report issues.</p>
    </details>
  </div>

  <!-- Download Button -->
  <a href="g:\myproject\AI Tools\CharacterAI_Guide.pdf" class="download-btn" download>⬇ Download Guide</a>

  <!-- Cards Section -->
  <div class="spotlight">
    <div class="card">
      <img src="g:\myproject\AI Tools\Image\notionAI.jpg" alt="Notion AI">
      <h3>📝 Notion AI</h3>
      <a href="#">Try Now</a>
    </div>

    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/2922/2922561.png" alt="Writing Assistant">
      <h3>✍ Writing Assistant</h3>
      <a href="#">Use Now</a>
    </div>

    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Brainstorming">
      <h3>💡 Brainstorm Ideas</h3>
      <a href="#">Explore</a>
    </div>

    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/3208/3208676.png" alt="Summarizer">
      <h3>📚 Smart Summarizer</h3>
      <a href="#">Summarize</a>
    </div>
  </div>


  </div>
</body>
</html>