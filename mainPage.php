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
  <link rel="stylesheet" href="C:\xampp\htdocs\AI Tool Guide\designMainPage.css">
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
    }
  .content {
      position: relative;
      z-index: 1;
      color: white;
      padding: 40px;
      text-align: center;
    }


    /* title style */
  .title{
      font-size: 30px;
      padding-top: 70px;
    }

  .title{
      font-size: 30px;
      padding-bottom: 0px;
      
    }
  .title2{
      font-size: 80px;
      padding-top:45px ;
      padding-bottom: 50px;
    }
  .post-title{
      font-size: 30px;
      padding-top: 30px;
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
    .fun-facts h1 {
      margin: 0 0 12px;
      font-size: 1.6em;
      color: #00ffcc;
      letter-spacing: .3px;
    }
    .facts {
      position: relative;
      height: 2.4em; /* keeps box height stable */
      font-size: 30px;
    }
    .fact {
      position: absolute;
      inset: 0;
      opacity: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0 5px;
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



 /* All about button */
  .my-button1{
      text-decoration: none;
      color: #e0ecf6;
    }
  .my-button {
      background-color: rgba(39,57,8, 0.8); 
      border: none;
      color: white; 
      padding: 15px 32px; 
      text-align: center;
      text-decoration: none;
      display: inline-block;
      font-size: 16px;
      border-radius: 5px; 
      cursor: pointer; 
      transition: background-color 0.3s ease;
      

    }
    
  .my-button:hover {
      background-color: #1F7D53; 
    }


  .explore{
      font-size: 50px;
      color: #e0ecf6;
      text-align: center;
      

    }




 /* all about about us */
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
      padding-top: 40px;
    }
  .section {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
  .section h2 {
      color: #d1dae6;
      font-size: 2.4em;
      font-weight: 600;
      margin-bottom: 18px;
      letter-spacing: 1px;
    }
  .section p {
      color: #dddee6;
      font-size: 1.07em;
      line-height: 1.65;
      margin-bottom: 26px;
    }
  .section .btn {
      width: fit-content;
      padding: 10px 28px;
      background: #384eda;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 1.08em;
      cursor: pointer;
      transition: background 0.2s;
      text-decoration: none;
    }
  .section .btn:hover {
      background: #223097;
      box-shadow: 0 0 8px #384eda;
    }
  @media (max-width: 800px) {
      .container {
        flex-direction: column;
        gap: 24px;
      }
    }



/* contact us */
  .contact-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      padding: 60px 16px;
      gap: 32px;
    }
  .contact-info {
      flex: 1 1 300px;
      max-width: 350px;
      margin-right: 24px;
    }
  .contact-info h2 {
      color: #dbe0e6;
      font-size: 2.7em;
      margin-bottom: 16px;
    }
  .contact-info p {
      color: #e5e9f1;
      margin-bottom: 24px;
      font-size: 1.15em;
    }
  .contact-info a,
  .contact-info span {
      color: #f1f3f6;
      text-decoration: none;
      font-size: 1.08em;
      display: block;
      margin-bottom: 8px;
    }
  .contact-info .icon {
      margin-right: 7px;
    }
  .social {
      margin-top: 18px;
    }
  .social a {
      display: inline-block;
      margin-right: 10px;
      font-size: 1.1em;
      color: #f0f3f7;
      text-decoration: none;
    }
  .contact-form {
      flex: 1 1 320px;
      background: rgba(31, 125, 83,0.8);
      padding: 32px 24px 24px 24px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(24,99,218,0.08);
      color: #ecf2f6;
      min-width: 320px;
      max-width: 400px;
    }
  .contact-form label {
      display: block;
      margin-bottom: 6px;
      font-size: 1.08em;
    }
  .contact-form input,
  .contact-form textarea {
      width: 100%;
      padding: 10px 8px;
      border-radius: 6px;
      border: none;
      margin-bottom: 16px;
      font-size: 1em;
      outline: none;
      color: #24333d;
    }
  .contact-form input[type="text"],
    .contact-form input[type="email"] {
      margin-bottom: 16px;
    }
    .contact-form textarea {
      min-height: 80px;
      resize: vertical;
    }
    .contact-form .privacy {
      font-size: 0.97em;
      margin-bottom: 18px;
      color: #b0cfec;
    }
    .contact-form .privacy a {
      color: #bee0fc;
      text-decoration: underline;
    }
    .contact-form button {
      background: rgb(10, 64, 12);
      color: #fff;
      border: none;
      padding: 11px 30px;
      border-radius: 5px;
      font-size: 1.12em;
      cursor: pointer;
      transition: background 0.22s;
    }
    .contact-form button:hover {
      background: #0A400C;
      box-shadow: 0 0 10px #f4f5f4;
    }
    @media (max-width: 900px) {
      .contact-container {
        flex-direction: column;
        align-items: stretch;
        gap: 0;
      }
      .contact-info, .contact-form {
        max-width: 100%;
        margin: 0 0 28px 0;
      }
    }
    .icon{
      color: #d1dae6;
      text-decoration: none;
      
    }





/* Explore page */

     .explore{
      padding-top: 50px;
     }

     .subjects {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 20px;
            padding-top: 80px;
            
        }
        .subject {
            background: rgba(39,57,8, 0.8);
            padding: 30px;
            margin: 10px;
            width: 215px;
            border-radius: 5px;
            box-shadow: 2px 3px 10px rgba(0, 0, 0, 0.7);
            text-decoration: none;
            color: white;
            font-weight: bold;
	    font-size:20px;
        }
        .subject:hover {
            background-color:rgba(31, 125, 83,0.8);
	    flex-grow:0.3;
	    color:white;
	    
          }

          
/* Connect with me */
         
.connect-section {
  text-align: center;
  color: #fff;
  margin-top: 10vh;
}

.connect-section h1 {
  font-size: 3vw;
  font-weight: bold;
  margin-bottom: 40px;
  text-shadow: 2px 2px 8px #000;
}

.social-buttons {
  display: flex;
  justify-content: center;
  gap: 2vw;
  flex-wrap: wrap;
}

.btn {
  display: flex;
  align-items: center;
  font-size: 1.2vw;
  font-weight: 500;
  border-radius: 60px;
  padding: 10px 40px;
  text-decoration: none;
  transition: transform 0.15s, box-shadow 0.15s;
  box-shadow: 0 8px 24px rgba(0,0,0,0.2);
  margin: 20px 0;
}

.btn .icon {
  font-family: "Font Awesome 6 Free";
  font-weight: 900;
  margin-right: 16px;
  font-size: 2vw;
}

/* Platform Colors */
.youtube {background: rgba(255,53,53,0.6); color: #fff;}
.instagram {background: rgba(237, 65, 126,0.6); color: #fff;}
.twitter {background: rgba(40, 113, 242,0.6 ); color: #fff;}
.twitch {background:rgba(139, 79, 217,0.6); color: #fff;}
.discord {background: rgba(107, 84, 207,0.6); color: #fff;}

.btn:hover {
  transform: translateY(-4px) scale(1.06);
  box-shadow: 0 12px 32px rgba(0,0,0,0.25);
  opacity: 0.92;
}




/* Rating */
 .rating-form {
      width: 370px;
      margin: 80px auto;
      padding: 60px;
      background: rgba(31, 125, 83,0.8);
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      text-align: center;
      direction: rtl;
    }
    .rating-form input[type="radio"] {
      display: none;
    }
    .rating-form label {
      font-size: 60px;
      color: #ccc;
      cursor: pointer;
      transition: color 0.2s;
    }
    .rating-form input:checked ~ label,
    .rating-form label:hover,
    .rating-form label:hover ~ label {
      color: gold;
    }
    button {
      margin-top: 20px;
      padding: 30px 40px;
      background-color: #4CAF50;
      color: #fff;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    h2
    {
      color: #e0ecf6;
      font-size: 2.4em;
      font-weight: 600;
      margin-bottom: 18px;
      letter-spacing: 1px;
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
      <a href="userSignup.php">Signup</a>
      <a href="userlogin.php">Login</a>
      <a href="logout.php">Logout</a>

    
    </div>
  </div>
  <div class="content">
    <h1 class="title">Know more about what you use</h1>
    <h1 class="title2"> IntelliList  <span>AI</span></h1> 
    <div class="fun-facts">
      <h1>✨ Why to use AI tools?</h1>
      <div class="facts" aria-live="polite">
        <div class="fact">Connect with the rest of the world!</div>
        <div class="fact">Automates repetitive tasks and boosts productivity.</div>
        <div class="fact">Minimizes human error, ensuring precise and consistent results.</div>
        <div class="fact">Enables smarter, data-driven decision-making.</div>
        <div class="fact">Provides reliable, always-on performance and customer support.</div>
      </div>
    </div>
    <button class="my-button">
  <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
      <a href="ExploreAItools.php" class="my-button1">Explore AI Tools</a>
  <?php else: ?>
      <a href="userlogin.php?redirect=ExploreAItools.php" class="my-button1">Explore AI Tools</a>
  <?php endif; ?>
</button>

  </div>

  <div class="container">
    <div class="section">
      <h2>About Us</h2>
      <p>
        • Organize popular and emerging AI tools by category (e.g., assistants, image/video, coding, productivity, etc.) for easy <br />
        • Provide key details and descriptions for each tool, including name, logo, features, platform compatibility, and pricing.<br />
        • Update the guide regularly to showcase new tools, features, and ensure information is current.<br />
        • Design for accessibility and clarity, using search, filters, visual aids (logos, tables), and language suitable for both technical and non-technical users.<br />
        • Present AI tools in clearly defined categories for easy exploration.
      </p>
    </div>

    <div class="section">
      <h2>Our Vision</h2>
      <p>
        The vision of the project is to develop an interactive and regularly updated online guide that showcases the most popular and emerging AI tools. This guide aims to:
        Organize AI tools into clear categories for easy navigation and exploration.
        Provide detailed descriptions, features, comparisons, and user reviews for each AI tool.
        Assist both technical and non-technical users in discovering and selecting AI-powered solutions that best meet their needs.
        Enable interactive features like side-by-side comparisons, searches, filters, and community reviews to support informed decision-making.
      </p>
    </div>
  </div>

  <div class="contact-container">
    <h1>Contact Us</h1>
    <div class="contact-info">
      <h2>Contact us</h2>
      <p>We would like to hear from you!</p>
      <span class="icon">📍</span><a href="#">Karad</a>
      <span class="icon">✉</span><a href="mail:connect@factor.com">ABCDgmail.com</a>
      <span class="icon">📞</span><a href="tel:+440197532486">91 123456789</a>
    </div>

    <!-- FEEDBACK FORM -->
    <form class="contact-form" action="" method="post">
      <h1>Feedback Form</h1>
      <label for="fname">Name</label>
      <input type="text" id="fname" name="fname" placeholder="Your name" required />

      <label for="lname">Email</label>
      <input type="email" id="lname" name="lname" placeholder="Your email" required />

      <label for="subject">Feedback</label>
      <textarea id="subject" name="subject" placeholder="Write your Feedback......" required></textarea>

      <button type="submit">Submit</button>
    </form>

    <!-- RATING FORM -->
    <div class="rating-form">
      <h2>Rating</h2>
      <form action="" method="post">
        <input type="radio" id="star5" name="rating" value="5" required />
        <label for="star5">&#9733;</label>

        <input type="radio" id="star4" name="rating" value="4" />
        <label for="star4">&#9733;</label>

        <input type="radio" id="star3" name="rating" value="3" />
        <label for="star3">&#9733;</label>

        <input type="radio" id="star2" name="rating" value="2" />
        <label for="star2">&#9733;</label>

        <input type="radio" id="star1" name="rating" value="1" />
        <label for="star1">&#9733;</label>

        <br />
        <button type="submit">Submit Rating</button>
      </form>
    </div>

    <div class="connect-section">
      <hr />
      <h1> Connect With Me</h1>
      <div class="social-buttons">
        <a class="btn youtube" href="#"><span class="icon">&#xf167;</span> YouTube</a>
        <a class="btn instagram" href="#"><span class="icon">&#xf16d;</span> Instagram</a>
        <a class="btn twitter" href="#"><span class="icon">&#xf099;</span> Twitter</a>
        <a class="btn twitch" href="#"><span class="icon">&#xf1e8;</span> Twitch</a>
        <a class="btn discord" href="#"><span class="icon">&#xf392;</span> Discord</a>
      </div>
      <br />
      <hr />
    </div>
  </div>
</body>
</html>