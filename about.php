<!DOCTYPE html>
<html lang="en">
<head>

<link rel="icon" type="image/x-icon" href="image/logoo.png">
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="theme-color" content="#3080bb">
  <title>thodufeel</title>
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-color: #3080bb;
      color: #eee;
      font-family: 'Poppins', sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      min-height: 100vh;
      overflow-x: hidden;
      padding: 20px;
      position: relative;
    }

    /* Navbar */
    .navbar {
      width: 100%;
      position: fixed;
      top: 0;
      z-index: 999;
      background: rgba(255, 255, 251, 0.1);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .nav-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      height: 60px;
      max-width: 1050px;
      margin: auto;
      padding: 0 20px;
    }

    .nav-container .logo h1 {
      font-family: 'Dancing Script', cursive;
      font-size: 24px;
      color: white;
      text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
    }

    .menu-items {
      display: flex;
      list-style: none;
    }

    .menu-items li {
      margin-left: 20px;
    }

    .menu-items a {
      text-decoration: none;
      color: white;
      font-size: 1rem;
      font-weight: 500;
      transition: 0.3s;
      padding: 5px 10px;
      border-radius: 5px;
    }

    .menu-items a:hover {
      color: #3050bb;
      font-weight: 600;
    }

    .menu-items a.active {
      color: #3050bb;
      font-weight: 600;
    }

    /* Navbar Logo */
    .logo img {
      height: 155px;
      width: auto;
      margin-top: 10px;
    }

    /* Hamburger */
    #toggle {
      display: none;
    }

    .hamburger-lines {
      display: none;
      flex-direction: column;
      justify-content: space-between;
      height: 20px;
      width: 30px;
      cursor: pointer;
    }

    .hamburger-lines span {
      background: white;
      height: 3px;
      width: 100%;
      border-radius: 5px;
      transition: all 0.3s ease-in-out;
    }

    @media (max-width: 768px) {
      .hamburger-lines {
        display: flex;
      }

      .menu-items {
        position: absolute;
        top: 60px;
        left: 0;
        width: 100%;
        background-color: rgba(51, 51, 51, 0.5);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        flex-direction: column;
        align-items: center;
        padding: 20px 0;
        transform: translateX(-100%);
        transition: transform 0.3s ease-in-out;
      }

      .menu-items li {
        margin: 15px 0;
      }

      #toggle:checked ~ .menu-items {
        transform: translateX(0);
      }

      #toggle:checked ~ .hamburger-lines .line1 {
        transform: rotate(45deg) translate(5px, 5px);
      }

      #toggle:checked ~ .hamburger-lines .line2 {
        opacity: 0;
      }

      #toggle:checked ~ .hamburger-lines .line3 {
        transform: rotate(-45deg) translate(6px, -6px);
      }

      .logo img {
        height: 155px; /* Maintain 155px for tablet screens */
      }
    }

    @media (max-width: 480px) {
      .logo img {
        height: 130px; /* Slightly smaller for very small screens to avoid overflow */
      }
    }

    .logo-bg {
      position: absolute;
      color: white;
      opacity: 0.1;
      font-family: 'Dancing Script', cursive;
      white-space: nowrap;
      pointer-events: none;
      user-select: none;
    }

    .logo1 { top: 10%; left: 5%; font-size: 30px; transform: rotate(-10deg); }
    .logo2 { top: 30%; left: 20%; font-size: 45px; transform: rotate(5deg); }
    .logo3 { top: 60%; left: 10%; font-size: 35px; transform: rotate(-5deg); }
    .logo4 { top: 80%; left: 40%; font-size: 50px; transform: rotate(10deg); }
    .logo5 { top: 15%; left: 70%; font-size: 25px; transform: rotate(-7deg); }
    .logo6 { top: 50%; left: 80%; font-size: 40px; transform: rotate(12deg); }

    /* About Section */
    .about-section {
      position: relative;
      z-index: 1;
      margin-top: 100px;
      width: 100%;
      max-width: 800px;
      background-color: #1e3a8a;
      border-radius: 15px;
      padding: 40px;
      border: 1px solid #274fc7;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
      animation: fadeIn 1s ease-in-out;
      backdrop-filter: blur(8px);
      margin-left: auto;
      margin-right: auto;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      min-height: 400px;
    }

    .about-section h2 {
      font-family: 'Dancing Script', cursive;
      font-size: 2.8rem;
      margin-bottom: 20px;
      color: #d1e8ff;
      text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
      animation: bounceIn 1s;
    }

    .about-section h3 {
      font-size: 1.5rem;
      margin-bottom: 15px;
      color: #fff;
      font-weight: 600;
    }

    .about-section p {
      font-size: 1rem;
      line-height: 1.8;
      margin-bottom: 20px;
      color: #d1e8ff;
      max-width: 90%;
    }

    .about-section a {
      color: #63b3ed;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s;
    }

    .about-section a:hover {
      color: #a3dffa;
      text-decoration: underline;
    }

    .social-links {
      margin: 20px 0;
      display: flex;
      justify-content: center;
      gap: 20px;
    }

    .social-links a {
      font-size: 1.1rem;
    }

    .footer {
      margin-top: 30px;
      padding-top: 20px;
      border-top: 1px solid #274fc7;
      font-size: 14px;
      color: #d1e8ff;
      width: 100%;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes bounceIn {
      0% { transform: scale(0.9); opacity: 0; }
      60% { transform: scale(1.05); opacity: 1; }
      100% { transform: scale(1); }
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
      .about-section {
        padding: 30px;
        margin-top: 150px;
        min-height: 350px;
      }

      .about-section h2 {
        font-size: 2.4rem;
      }

      .about-section h3 {
        font-size: 1.3rem;
      }

      .about-section p {
        font-size: 0.95rem;
        max-width: 95%;
      }

      .social-links a {
        font-size: 1rem;
      }

      .logo-bg {
        font-size: 20px !important;
      }
    }

    @media (max-width: 480px) {
      .about-section {
        padding: 20px;
        margin-top: 130px;
        min-height: 300px;
      }

      .about-section h2 {
        font-size: 2rem;
      }

      .about-section h3 {
        font-size: 1.2rem;
      }

      .about-section p {
        font-size: 0.9rem;
        max-width: 100%;
      }

      .social-links {
        flex-direction: column;
        gap: 10px;
      }

      .social-links a {
        font-size: 0.95rem;
      }

      .footer {
        font-size: 12px;
      }

      .logo-bg {
        font-size: 16px !important;
      }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar">
    <div class="nav-container">
      <input type="checkbox" id="toggle" />
      <label for="toggle" class="hamburger-lines">
        <span class="line line1"></span>
        <span class="line line2"></span>
        <span class="line line3"></span>
      </label>
      <div class="logo">
        <a href="https://www.instagram.com/thodufeel/" target="_blank" rel="noopener noreferrer">
          <img src="image/logo.png" alt="Thodufeel Logo" />
        </a>
      </div>
      <ul class="menu-items">
        <li><a href="textbox.php">Home</a></li>
        <li><a href="#" class="active">About</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="javascript:void(0);" onclick="window.history.back();">Go Back</a></li>
      </ul>
    </div>
  </nav>

  <!-- Background Logos -->
  <div class="logo-bg logo1">thodufeel</div>
  <div class="logo-bg logo2">thodufeel</div>
  <div class="logo-bg logo3">thodufeel</div>
  <div class="logo-bg logo4">thodufeel</div>
  <div class="logo-bg logo5">thodufeel</div>
  <div class="logo-bg logo6">thodufeel</div>

  <!-- About Section -->
  <div class="about-section">
    <h2>About Thodufeel</h2>
    <h3>Your Hub for Arts & Entertainment</h3>
    <p>Thodufeel is a creative platform dedicated to bringing joy, laughter, and relatability through the art of memes. Specializing in "zindagi simple rakho, haste raho" (keep life simple, keep smiling), we craft content that resonates with the everyday experiences of our audience.</p>
    <p>With over Huge Number's of followers and counting 📈, our Instagram page is a growing community where humor meets heart. 💙 From witty one-liners to thought-provoking quotes, we aim to make your day a little brighter. Join us in celebrating life’s ups and downs with a smile!</p>
    <div class="social-links">
      <a href="https://www.instagram.com/thodufeel/" target="_blank" rel="noopener noreferrer">Follow us on Instagram</a>
      <a href="mailto:thodufeel@gmail.com">thodufeel@gmail.com</a>
    </div>
    <div class="footer">
      <p>© 2025 Thodufeel. All Rights Reserved.</p>
    </div>
  </div>

  <script>
    function goBack() {
      window.history.back();
    }
  </script>
</body>
</html>