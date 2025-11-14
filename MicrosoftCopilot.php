<?php
// Connect to MySQL database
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
    /* Extra styling for square info boxes */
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
<div><img src="MicrosoftCopilot.jpg" width="300px" class="logo" >
    </div>
    <div>
    <h1 class="logoName">Microsoft Copilot </h1>
    </div>



    <!-- FAQ Section with square boxes -->
  <div class="faq">
    <div class="info-box">
   
  <details open>
    <summary>ℹ️ About Microsoft Copilot</summary>
    <p>
      Microsoft Copilot is an advanced AI assistant developed by Microsoft, built into Microsoft 365 apps such as Word, Excel, PowerPoint, Outlook, and Teams. 
      It uses large language models (like OpenAI’s GPT technology) combined with Microsoft Graph data (emails, documents, calendars, chats, and meetings) 
      to deliver context-aware suggestions and generate useful outputs directly inside the apps you use every day.
    </p>
    <p>
      Unlike standalone chatbots, Copilot is deeply integrated with Microsoft’s ecosystem, making it a <b>work-focused AI assistant</b>. 
      It can write and refine documents, analyze spreadsheets, design professional slides, summarize long email threads, and even provide meeting recaps with action items. 
      Copilot is designed to improve productivity, reduce manual work, and help users focus on higher-value tasks.
    </p>
    <p>
      Microsoft has also introduced <b>Copilot Studio</b>, a platform that allows organizations to customize Copilot for their specific workflows and connect it with business apps, data, and internal processes. 
      This makes Copilot not only a personal productivity tool but also a scalable enterprise AI solution.
    </p>
  </details>
</div>

<!-- NEW SECTION -->
<div class="info-box">
  <details>
    <summary>📜 History & Development</summary>
    <p>
      Microsoft first announced <b>Copilot</b> in March 2023 as part of its Microsoft 365 suite. 
      The tool was developed in collaboration with <b>OpenAI</b>, leveraging the GPT-4 language model and Microsoft’s Azure AI infrastructure.
    </p>
    <p>
      Initially launched as a preview for enterprise customers, Copilot quickly gained popularity due to its seamless integration with Word, Excel, PowerPoint, and Teams. 
      By late 2023, Microsoft expanded Copilot into Windows 11, embedding AI features directly into the operating system.
    </p>
    <p>
      In 2024, Microsoft introduced <b>Copilot Studio</b> to let businesses build custom AI copilots, connect them with proprietary data, and extend AI into their own apps. 
      Today, Copilot stands as a central part of Microsoft’s vision to make AI a daily productivity companion for individuals and enterprises.
    </p>
  </details>
</div>

    

    <div class="info-box">
      <details>
        <summary>📘 What is Microsoft Copilot?</summary>
        <p>Copilot is Microsoft’s generative AI tool that combines OpenAI’s models with Microsoft Graph data. It understands context and provides intelligent responses directly inside Office apps to boost productivity and creativity.</p>
      </details>
    </div>

    <div class="info-box">
      <details>
        <summary>⚙️ Features</summary>
        <p>✦ Writing & summarizing text in Word & Outlook<br>
           ✦ Data analysis & chart generation in Excel<br>
           ✦ Slide creation in PowerPoint<br>
           ✦ Meeting summaries in Teams<br>
           ✦ Natural language search & task automation</p>
      </details>
    </div>

    <div class="info-box">
      <details>
        <summary>✅ Advantages</summary>
        <p>✔️ Saves time by automating tasks<br>
           ✔️ Improves productivity<br>
           ✔️ Enhances creativity<br>
           ✔️ Works seamlessly with Microsoft 365 ecosystem</p>
      </details>
    </div>

    <div class="info-box">
      <details>
        <summary>⚠️ Limitations</summary>
        <p>⚠️ Requires Microsoft 365 subscription<br>
           ⚠️ Responses may not always be accurate<br>
           ⚠️ Internet connection required<br>
           ⚠️ Limited offline support</p>
      </details>
    </div>

    <div class="info-box">
      <details>
        <summary>🔐 Privacy Concerns</summary>
        <p>Microsoft Copilot processes data securely within Microsoft 365 compliance frameworks. However, organizations should review policies to ensure sensitive business data is handled appropriately.</p>
      </details>
    </div>
    

    <div class="info-box">
      <details>
        <summary>🎥 Learn More (Videos)</summary>
        <ul>
          <li><a href="https://www.youtube.com/watch?v=ZVHoUoGqEo8" target="_blank">Introduction to Microsoft Copilot</a></li>
          <li><a href="https://www.youtube.com/watch?v=8Yuw8SWk0lE" target="_blank">Copilot in Word & Excel Demo</a></li>
          <li><a href="https://www.youtube.com/watch?v=QXrNfZQurYk" target="_blank">Copilot for PowerPoint</a></li>
          <li><a href="https://www.youtube.com/watch?v=JcAopn9a4RA" target="_blank">Copilot in Microsoft Teams</a></li>
        </ul>
      </details>
    </div>
  </div>

  <!-- Buttons Section -->
  <div style="display: flex; justify-content: center; gap: 20px; margin-top: 40px; margin-bottom: 40px;">
    <a class="download-btn" href="https://www.microsoft.com/en-us/microsoft-365/copilot" target="_blank">🚀 Try Microsoft Copilot</a>
  </div>

    
  </div>
</body>
</html>