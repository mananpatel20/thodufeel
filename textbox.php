<?php
// Start session for CSRF token
session_start();

// Generate CSRF token if not already set
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$success_message = '';
$error_message = '';
if (isset($_GET['status'])) {
    // Sanitize status parameter to prevent XSS
    $status = filter_var($_GET['status'], FILTER_SANITIZE_STRING);
    if ($status === 'success') {
        $success_message = '<p style="color: #1e90ff; font-weight: bold; text-align: center;">Submission successful! Thanks for sharing!</p>';
    } elseif ($status === 'error') {
        // Sanitize error message to prevent XSS
        $error_message = '<p style="color: #ff4444; font-weight: bold; text-align: center;">Error: ' . (isset($_GET['message']) ? htmlspecialchars(urldecode($_GET['message']), ENT_QUOTES, 'UTF-8') : 'Something went wrong') . '</p>';
    }
}

// Set security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Content-Security-Policy: default-src \'self\'; style-src \'self\' \'unsafe-inline\' https://fonts.googleapis.com; font-src \'self\' https://fonts.gstatic.com; img-src \'self\' https://i.imgflip.com https://www.instagram.com; script-src \'self\' \'unsafe-inline\';');
header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
header('Referrer-Policy: strict-origin-when-cross-origin');
?>

<!DOCTYPE html>
<html lang="en">
<head>

<link rel="icon" type="image/x-icon" href="image/logoo.png">
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="theme-color" content="#3080bb">
  <!-- Prevent clickjacking -->
  <meta http-equiv="X-Frame-Options" content="DENY">
  <!-- Prevent MIME type sniffing -->
  <meta http-equiv="X-Content-Type-Options" content="nosniff">
  <!-- Basic CSP to restrict sources -->
  <meta http-equiv="Content-Security-Policy" content="default-src 'self'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' https://i.imgflip.com https://www.instagram.com; script-src 'self' 'unsafe-inline';">
  <title>thodufeel</title>
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Kite+One&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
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
      text-align: center;
    }

    .navbar {
      width: 100%;
      position: fixed;
      top: 0;
      z-index: 999;
      background: rgba(255, 255, 255, 0.1);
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
    }

    .menu-items a:hover {
      color: #3050bb;
      font-weight: 600;
    }

    .logo img {
      height: 155px;
      width: auto;
      margin-top: 10px;
    }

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

    .container {
      position: relative;
      z-index: 1;
      margin-top: 100px;
      width: 100%;
      max-width: 500px;
      background-color: rgba(0, 0, 0, 0.7);
      border-radius: 15px;
      padding: 25px;
      border: 1px solid #333;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
      animation: fadeIn 1s ease-in-out;
      backdrop-filter: blur(6px);
      margin-left: auto;
      margin-right: auto;
    }

    .mac-header {
      display: flex;
      gap: 10px;
      margin-bottom: 20px;
    }

    .mac-header span {
      width: 14px;
      height: 14px;
      border-radius: 50%;
      display: inline-block;
    }

    .red { background-color: #3080bb; }
    .yellow { background-color: rgb(252, 251, 250); }
    .green { background-color: #3080bb; }

    .welcome-text {
      margin-bottom: 20px;
      animation: bounceIn 1s;
      font-size: 1.6rem;
    }

    form label {
      display: block;
      margin-top: 15px;
      margin-bottom: 5px;
      font-size: 14px;
      color: #ccc;
      text-align: left;
    }

    input, textarea {
      width: 100%;
      padding: 12px;
      background-color: #111;
      color: #fff;
      border: 1px solid #444;
      border-radius: 8px;
      outline: none;
      transition: border-color 0.3s;
      font-family: 'Kite One', sans-serif;
    }

    input:focus, textarea:focus {
      border-color: #1e90ff;
    }

    .submit-btn {
      width: 100%;
      margin-top: 20px;
      padding: 12px;
      background: linear-gradient(to right, #1e3a8a, #274fc7);
      border: none;
      color: white;
      font-weight: bold;
      border-radius: 25px;
      cursor: pointer;
      box-shadow: 0 0 12px rgba(39, 79, 199, 0.6);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { box-shadow: 0 0 12px rgba(39, 79, 199, 0.6); }
      50% { box-shadow: 0 0 20px rgba(39, 79, 199, 0.9); }
      100% { box-shadow: 0 0 12px rgba(39, 79, 199, 0.6); }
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

    @media (max-width: 480px) {
      .welcome-text { font-size: 18px; }
      input, textarea { font-size: 14px; }
      .submit-btn { font-size: 14px; padding: 10px; }
      .logo-bg { font-size: 16px !important; }
    }

    .menu-items a.active {
      color: #3050bb;
      font-weight: 600;
    }

    .meme-of-week {
      text-align: center;
      margin: 40px auto;
      max-width: 600px;
      background-color: rgba(255, 255, 255, 0.05);
      border-radius: 15px;
      padding: 20px;
      animation: fadeIn 1s ease-in-out;
    }

    .meme-of-week img {
      width: 100%;
      border-radius: 10px;
      margin: 15px 0;
    }

    .meme-of-week h3 {
      font-size: 1.5rem;
      color: #fff;
      margin-bottom: 15px;
    }

    .meme-of-week p {
      font-size: 1rem;
      color: #ccc;
      font-style: italic;
      transition: opacity 0.5s ease-in-out;
    }

    .meme-of-week p.fade {
      opacity: 0;
    }

    .grid-container {
      position: relative;
      width: 100%;
      max-width: 600px;
      height: 400px;
      margin: 40px auto;
    }

    .grid {
      --radius: 38px;
      --perspective: 800px;
      --width: 280px;
      position: absolute;
      left: 0;
      right: 0;
      top: -2.5rem;
      bottom: -2.5rem;
      display: grid;
      grid-template-columns: repeat(5, 1fr);
    }

    .grid .area {
      position: relative;
      z-index: 1;
    }

    .glow,
    .glow-in1,
    .glow-in2,
    .glow-out1,
    .glow-out2 {
      position: absolute;
      overflow: hidden;
      border-radius: inherit;
      filter: brightness(1.5);
      pointer-events: none;
    }

    .glow::before,
    .glow-in1::before,
    .glow-in2::before,
    .glow-out1::before,
    .glow-out2::before {
      transform: translate(-50%, -50%) rotate(45deg);
      position: absolute;
      top: 50%;
      left: 50%;
      width: 180%;
      height: 180%;
      content: "";
      transition: transform 1.5s ease;
    }

    .glow::before {
      z-index: -2;
      background: conic-gradient(
        #b52f2f 0%,
        transparent 20%,
        #cf8030 50%,
        black 60%,
        transparent 80%,
        #b52f2f 100%
      );
    }

    .glow-in1::before {
      background: conic-gradient(
        from 0turn at 50% 30%,
        #b52f2f 12%,
        transparent 17%,
        transparent 90%,
        #b52f2f 100%
      );
    }

    .glow-in2::before {
      background: conic-gradient(
        from 0turn at 45% 60%,
        transparent 30%,
        #cf8030 55%,
        transparent 60%
      );
    }

    .glow {
      filter: blur(18px);
      inset: 5px;
      opacity: 0.5;
      z-index: 3;
    }

    .glow-in1,
    .glow-in2 {
      filter: blur(50px);
      inset: -15px;
      opacity: 0.5;
    }

    .glow-in2 {
      opacity: 0.2;
    }

    .glow-out1 {
      inset: -1px;
      z-index: 1;
      opacity: 0.5;
    }

    .glow-out2 {
      inset: 6px;
      opacity: 1;
      transform: translateZ(10px);
      border-radius: calc(var(--radius) * 0.8);
    }

    .glow-out1::before,
    .glow-out2::before {
      background: conic-gradient(
        #b52f2f 0%,
        transparent 10%,
        transparent 35%,
        #cf8030 50%,
        transparent 60%,
        transparent 90%,
        #b52f2f 100%
      );
    }

    .wrap:hover .glow::before,
    .wrap:hover .glow-in1::before,
    .wrap:hover .glow-in2::before,
    .wrap:hover .glow-out1::before,
    .wrap:hover .glow-out2::before {
      transform: translate(-50%, -50%) rotate(410deg);
    }

    .wrap {
      display: flex;
      align-items: center;
      justify-items: center;
      position: absolute;
      left: 50%;
      top: 50%;
      transform: translateX(-50%) translateY(-50%);
      z-index: 9;
      border-radius: var(--radius);
    }

    .wrap::before {
      box-shadow:
        0 60px 140px 30px rgb(37, 150, 190),
        0 -60px 120px rgba(37, 150, 190, 0.4);
      background: rgba(0, 0, 0, 0.4);
      position: absolute;
      content: "";
      inset: 8px;
      filter: blur(5px);
      border-radius: 50px;
    }

    .card {
      padding: 7px 7px 7px 7px;
      border-radius: inherit;
    }

    .card,
    .glare::before {
      transform-style: preserve-3d;
      will-change: transform;
    }

    .wrap:hover .card {
      transform: perspective(var(--perspective)) rotateX(0) rotateY(0) scale3d(1, 1, 1);
    }

    .card-bg {
      content: "";
      position: absolute;
      inset: 0;
      border-radius: inherit;
      background: linear-gradient(to bottom, rgb(41, 164, 181) 40%, #3050bb 100%);
      box-shadow:
        0 15px 20px rgb(37, 150, 190),
        inset 0 0 3px rgba(255, 255, 255, 0.1),
        inset 0 29px 5px -31px white;
      z-index: 2;
    }

    .card-content {
      box-shadow:
        inset 0 0 2px rgba(255, 255, 255, 0.1),
        inset 0 0 70px #2e303c,
        inset 40px 70px 30px -20px rgba(0, 0, 0, 0.3),
        inset 0 30px 5px -30px rgba(255, 255, 255, 0.7),
        inset 0 -3px 2px -2px white;
      background: linear-gradient(to bottom, rgb(14, 37, 58) 40%, rgb(16, 66, 101) 100%);
      padding: 20px 28px 0 28px;
      border-radius: calc(var(--radius) * 0.8);
      transform-style: preserve-3d;
      transform: translateZ(10px);
      position: relative;
      z-index: 3;
    }

    .card,
    .card-content,
    .glare::before {
      transition: 2s cubic-bezier(0.03, 1, 0.5, 1);
    }

    header {
      line-height: 20px;
      margin-bottom: 3px;
      position: relative;
      transform: translateZ(30px);
      transform-style: preserve-3d;
      color: rgba(255, 255, 255, 0.6);
      transition: all 0.3s ease;
    }

    header .title {
      font-size: 12px;
    }

    header .views {
      font-size: 20px;
      font-weight: 700;
      display: flex;
      align-items: center;
      max-width: 50%;
      position: relative;
    }

    header .number {
      text-align: right;
      overflow: visible;
      display: flex;
      width: 64px;
      font-size: 20px;
      font-weight: 700;
      position: relative;
      z-index: 11;
    }

    header .number::before {
      position: absolute;
      bottom: 0;
      left: 14px;
      content: ",";
    }

    header .number > div {
      display: grid;
      width: 12px;
      height: 20px;
      line-height: 20px;
      margin-right: 1px;
      text-align: center;
      animation: units ease 3s forwards;
    }

    header .number > div:nth-child(2) {
      margin-left: 7px;
    }

    header .views:hover .number > div {
      animation: none;
    }

    header .number > span {
      line-height: 20px;
    }

    header .views-container {
      display: flex;
      align-items: center;
      position: relative;
      margin-left: 5px;
    }

    header .views-label {
      font-size: 20px;
      font-weight: 700;
      color: rgba(255, 255, 255, 0.6);
      margin-left: 5px;
      transition: all 0.2s ease;
    }

    header .views:hover .views-label {
      color: white;
    }

    header span[data-label] {
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 10;
      top: 0;
    }

    header span[data-label]::before,
    header span[data-label]::after {
      content: attr(data-label);
      transition: all 0.2s ease;
      position: absolute;
      left: 0;
    }

    header span[data-label]::before {
      transform: translateY(-20px);
      color: white;
    }

    header span[data-label]::after {
      transform: translateY(0);
    }

    header .views:hover span[data-label]::before {
      transform: translateY(0);
    }

    header .views:hover span[data-label]::after {
      transform: translateY(20px);
    }

    header .views:hover .number {
      color: white;
      transform: none;
    }

    header .icon {
      border-radius: 50%;
      font-size: 24px;
      padding: 2px 0 0 0;
      width: 40px;
      height: 40px;
      position: absolute;
      right: -6px;
      top: 0px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow:
        0 0 1px 2px rgba(250, 187, 15, 0.7),
        0 -3px 2px 5px rgba(0, 0, 0, 0.3),
        0 0 1px 3px black,
        0 3px 3px 2px #ff98a8;
      transform-style: preserve-3d;
      transition: all 0.3s ease;
    }

    header .icon::before,
    header .icon::after {
      content: "";
      position: absolute;
      inset: 1px;
      border-radius: 50%;
      box-shadow: 0 0 1px 2px #fabb0f;
      transition: all 0.3s ease;
      opacity: 0;
      pointer-events: none;
    }

    header .icon:hover::before,
    header .icon:hover::after {
      animation: ring 1.5s ease infinite;
    }

    header .icon:hover::after {
      animation-delay: 750ms;
    }

    header .icon svg {
      display: block;
      animation: heart 1.5s linear infinite;
      pointer-events: none;
    }

    header .icon:hover svg {
      animation-duration: 0.8s;
    }

    header .icon:hover {
      background-color: #1e191e;
    }

    footer:hover,
    header .views:hover .number {
      color: white;
    }

    .chart {
      width: var(--width);
    }

    .chart svg {
      display: block;
      width: 100%;
      overflow: visible;
    }

    .chart svg line {
      animation: lines 5s ease calc(1s + var(--i) * 0.05s) infinite;
      opacity: 0;
      stroke: rgba(255, 255, 255, 0.5);
      filter: drop-shadow(0 -4px 1px rgba(0, 0, 0, 0.7));
    }

    footer {
      font-size: 10px;
      font-weight: 500;
      display: flex;
      transform: translateZ(30px) translateY(-3px);
      transition: all 0.3s ease;
      transform-style: preserve-3d;
      margin: -10px -10px 0 -10px;
    }

    footer span {
      width: 100%;
      display: block;
      animation: labels 5s ease calc(1s + var(--i) * 0.1s) infinite;
      opacity: 0;
    }

    footer span::before {
      transition: all 0.2s ease;
      content: attr(data-label);
      display: block;
      text-align: center;
      font-weight: 600;
      width: 100%;
      padding: 15px 0;
      pointer-events: none;
      color: rgba(255, 255, 255, 0.6);
    }

    footer span:hover::before {
      color: white;
      transform: translateY(-5px) scale(1.3);
      text-shadow: 0 7px 3px rgba(0, 0, 0, 0.3);
    }

    .path1-g {
      transform: translateY(-3px);
    }

    .path1,
    .path2 {
      stroke-dasharray: 0 510;
      stroke-dashoffset: 1;
      animation: path 5s ease infinite 1s;
    }

    .path1:nth-child(2),
    .path2:nth-child(2) {
      transform: translateY(5px);
    }

    .glare {
      position: absolute;
      overflow: hidden;
      border-radius: inherit;
      filter: blur(10px);
      inset: 5px;
      opacity: 0.5;
      pointer-events: none;
    }

    .glare::before {
      content: "";
      position: absolute;
      top: 50%;
      left: 50%;
      background: white;
      filter: blur(60px);
      border-radius: 50%;
      width: 100px;
      height: 100px;
      transform: translate(-50%, -50%);
      opacity: 0;
    }

    .area:nth-child(1):hover ~ .wrap .glare::before {
      transform: translate(-200%, -200%);
      opacity: 0.7;
    }

    .area:nth-child(2):hover ~ .wrap .glare::before {
      transform: translate(-120%, -200%) scaleX(1.2);
      opacity: 0.5;
    }

    .area:nth-child(3):hover ~ .wrap .glare::before {
      transform: translate(-50%, -200%) scaleX(1.5);
      opacity: 0.5;
      background-color: #ffc2c2;
    }

    .area:nth-child(4):hover ~ .wrap .glare::before {
      transform: translate(30%, -200%) scaleX(1.2);
      opacity: 0.5;
      background-color: #ff9393;
    }

    .area:nth-child(5):hover ~ .wrap .glare::before {
      transform: translate(110%, -200%);
      opacity: 0.7;
      background-color: #ff5e5e;
    }

    .area:nth-child(6):hover ~ .wrap .glare::before {
      transform: translate(-230%, -50%) scaleY(1.2);
      opacity: 0.7;
      background-color: #fffca6;
    }

    .area:nth-child(7):hover ~ .wrap .glare::before {
      transform: translate(-200%, -50%);
      opacity: 0.5;
      background-color: #fffca6;
    }

    .area:nth-child(8):hover ~ .wrap .glare::before {
      filter: blur(100px);
    }

    .area:nth-child(9):hover ~ .wrap .glare::before {
      transform: translate(110%, -50%);
      opacity: 0.5;
      background-color: #ff9393;
    }

    .area:nth-child(10):hover ~ .wrap .glare::before {
      transform: translate(140%, -50%) scaleY(1.2);
      opacity: 0.7;
      background-color: #ff9393;
    }

    .area:nth-child(11):hover ~ .wrap .glare::before {
      transform: translate(-200%, 100%);
      opacity: 0.7;
      background-color: #fffa5e;
    }

    .area:nth-child(12):hover ~ .wrap .glare::before {
      transform: translate(-120%, 100%) scaleX(1.2);
      opacity: 0.5;
      background-color: #fffca6;
    }

    .area:nth-child(13):hover ~ .wrap .glare::before {
      transform: translate(-50%, 100%) scaleX(1.5);
      opacity: 0.5;
      background-color: #fffdce;
    }

    .area:nth-child(14):hover ~ .wrap .glare::before {
      transform: translate(30%, 100%) scaleX(1.2);
      opacity: 0.5;
    }

    .area:nth-child(15):hover ~ .wrap .glare::before {
      transform: translate(110%, 100%);
      opacity: 0.7;
    }

    .area:nth-child(1):hover ~ .wrap .card {
      transform: perspective(var(--perspective)) rotateX(-15deg) rotateY(15deg) scale3d(1, 1, 1);
    }

    .area:nth-child(2):hover ~ .wrap .card {
      transform: perspective(var(--perspective)) rotateX(-15deg) rotateY(7deg) scale3d(1, 1, 1);
    }

    .area:nth-child(3):hover ~ .wrap .card {
      transform: perspective(var(--perspective)) rotateX(-15deg) rotateY(0) scale3d(1, 1, 1);
    }

    .area:nth-child(4):hover ~ .wrap .card {
      transform: perspective(var(--perspective)) rotateX(-15deg) rotateY(-7deg) scale3d(1, 1, 1);
    }

    .area:nth-child(5):hover ~ .wrap .card {
      transform: perspective(var(--perspective)) rotateX(-15deg) rotateY(-15deg) scale3d(1, 1, 1);
    }

    .area:nth-child(6):hover ~ .wrap .card {
      transform: perspective(var(--perspective)) rotateX(0) rotateY(15deg) scale3d(1, 1, 1);
    }

    .area:nth-child(7):hover ~ .wrap .card {
      transform: perspective(var(--perspective)) rotateX(0) rotateY(7deg) scale3d(1, 1, 1);
    }

    .area:nth-child(8):hover ~ .wrap .card {
      transform: perspective(var(--perspective)) rotateX(0) rotateY(0) scale3d(1, 1, 1);
    }

    .area:nth-child(9):hover ~ .wrap .card {
      transform: perspective(var(--perspective)) rotateX(0) rotateY(-7deg) scale3d(1, 1, 1);
    }

    .area:nth-child(10):hover ~ .wrap .card {
      transform: perspective(var(--perspective)) rotateX(0) rotateY(-15deg) scale3d(1, 1, 1);
    }

    .area:nth-child(11):hover ~ .wrap .card {
      transform: perspective(var(--perspective)) rotateX(15deg) rotateY(15deg) scale3d(1, 1, 1);
    }

    .area:nth-child(12):hover ~ .wrap .card {
      transform: perspective(var(--perspective)) rotateX(15deg) rotateY(7deg) scale3d(1, 1, 1);
    }

    .area:nth-child(13):hover ~ .wrap .card {
      transform: perspective(var(--perspective)) rotateX(15deg) rotateY(0) scale3d(1, 1, 1);
    }

    .area:nth-child(14):hover ~ .wrap .card {
      transform: perspective(var(--perspective)) rotateX(15deg) rotateY(-7deg) scale3d(1, 1, 1);
    }

    .area:nth-child(15):hover ~ .wrap .card {
      transform: perspective(var(--perspective)) rotateX(15deg) rotateY(-15deg) scale3d(1, 1, 1);
    }

    @keyframes labels {
      0% {
        transform: translateY(-30px);
        filter: blur(10px);
      }
      8% {
        transform: translateY(10px);
      }
      15% {
        transform: translateY(0);
        opacity: 1;
        filter: blur(0);
      }
      80% {
        transform: translateY(0);
        opacity: 1;
      }
      85% {
        filter: blur(0px);
        transform: translateY(-5px);
      }
      90% {
        transform: translateY(15px);
        opacity: 0;
        filter: blur(10px);
      }
    }

    @keyframes lines {
      0% {
        transform: translateY(0);
        opacity: 0;
      }
      7% {
        transform: translateY(-20px);
      }
      12% {
        transform: translateY(10px);
      }
      17% {
        transform: translateY(-5px);
      }
      25% {
        transform: translateY(0);
        opacity: 1;
      }
      80% {
        transform: translateY(0);
        opacity: 1;
      }
      85% {
        transform: translateY(-20px);
      }
      90% {
        transform: translateY(20px);
        opacity: 0;
      }
    }

    @keyframes heart {
      5% {
        transform: scale(0.8) translateZ(0px);
      }
      20% {
        transform: scale(1.2) translateZ(40px);
      }
      40% {
        transform: scale(1) translateZ(20px);
      }
      50% {
        transform: scale(1.2) translateZ(30px);
      }
      70% {
        transform: scale(0.8) translateZ(20px);
      }
      100% {
        transform: scale(1) translateZ(0px);
      }
    }

    @keyframes ring {
      0% {
        transform: scale(1);
        opacity: 0;
      }
      30% {
        transform: scale(1);
        opacity: 1;
      }
      100% {
        transform: scale(2);
        opacity: 0;
        filter: blur(5px);
      }
    }

    @keyframes path {
      0% {}
      30% {
        stroke-dasharray: 510 510;
      }
      80% {
        stroke-dashoffset: 1;
        stroke-dasharray: 510;
      }
      100% {
        stroke-dashoffset: 1;
        stroke-dashoffset: -510;
      }
    }

    @keyframes units {
      to {
        transform: translateY(calc(-100% * calc(var(--num) + 1)));
      }
    }

    .random-quote {
      margin: 40px auto;
      font-size: 1.4rem;
      color: #fff;
      text-align: center;
      max-width: 600px;
      background-color: #3080bb;
      border-radius: 10px;
      padding: 15px;
      animation: fadeIn 1s ease-in-out;
      transition: opacity 0.5s ease-in-out;
    }

    .random-quote.fade {
      opacity: 0;
    }

    @keyframes fadeQuote {
      0% { opacity: 0; transform: translateY(10px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    .footer {
      margin: 30px auto;
      padding-top: 20px;
      border-top: 1px solid #222;
      font-size: 13px;
      text-align: center;
      width: 100%;
      max-width: 600px;
    }

    .footer a {
      color: rgb(12, 46, 80);
      text-decoration: none;
    }

    .footer a:hover {
      text-decoration: underline;
    }

    @media (max-width: 480px) {
      .grid {
        --width: 200px;
        --radius: 20px;
      }
    }
  </style>
</head>
<body>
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
          <img src="image/logo.png" alt="Memes Portal Logo" />
        </a>
      </div>
      <ul class="menu-items">
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="javascript:void(0);" onclick="window.history.back();">Go Back</a></li>
      </ul>
    </div>
  </nav>

  <div class="logo-bg logo1">thodufeel</div>
  <div class="logo-bg logo2">thodufeel</div>
  <div class="logo-bg logo3">thodufeel</div>
  <div class="logo-bg logo4">thodufeel</div>
  <div class="logo-bg logo5">thodufeel</div>
  <div class="logo-bg logo6">thodufeel</div>

  <div class="container">
    <div class="mac-header">
      <span class="red"></span>
      <span class="yellow"></span>
      <span class="green"></span>
    </div>
    <h2 class="welcome-text">Drop Your Story or Thoughts!</h2>
    <?php echo $success_message; ?>
    <?php echo $error_message; ?>
    <form method="POST" action="submit_code.php">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
      <label for="name">Your Name</label>
      <input type="text" name="name" id="name" placeholder="Enter your name" required maxlength="50">
      <label for="thoughts">Memes Thoughts</label>
      <textarea name="thoughts" id="thoughts" placeholder="Share your thoughts ideas feedback's to thodufeel..." rows="5" required maxlength="500"></textarea>
      <button class="submit-btn" type="submit">Submit</button>
    </form>
  </div>

  <div class="meme-of-week">
    <h3>Meme of the Week</h3>
    <img src="https://i.imgflip.com/4/30b1gx.jpg" alt="Drake Hotline Bling Meme" />
    <p id="meme-caption">When you ditch the study group but rush to Manek Chowk for late-night gathiya</p>
  </div>

  <div class="grid-container">
    <div class="grid">
      <div class="area"></div>
      <div class="area"></div>
      <div class="area"></div>
      <div class="area"></div>
      <div class="area"></div>
      <div class="area"></div>
      <div class="area"></div>
      <div class="area"></div>
      <div class="area"></div>
      <div class="area"></div>
      <div class="area"></div>
      <div class="area"></div>
      <div class="area"></div>
      <div class="area"></div>
      <div class="area"></div>
      <div class="wrap">
        <div class="card">
          <div class="glow-out1"></div>
          <div class="glow-out2"></div>
          <div class="glow"></div>
          <div class="card-bg"></div>
          <div class="card-content">
            <div class="glare"></div>
            <div class="glow-in1"></div>
            <div class="glow-in2"></div>
            <header>
              <p class="title">Instagram Post views</p>
              <div class="views">
                <div class="number">
                  <span>2M+</span>
                </div>
                <div class="views-container">
                  <span data-label="2M+"></span>
                  <span class="views-label">views</span>
                </div>
              </div>
              <div class="icon">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  viewBox="0 0 24 24"
                  fill="currentColor"
                  width="1em"
                  height="1em"
                >
                  <defs>
                    <linearGradient id="gradient" x1="0" x2="0" y1="0" y2="1">
                      <stop offset="0%" stop-color="#ffd867"></stop>
                      <stop offset="70%" stop-color="#ec526b"></stop>
                    </linearGradient>
                  </defs>
                  <path
                    fill="url(#gradient)"
                    d="m11.645 20.91-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z"
                  ></path>
                </svg>
              </div>
            </header>
            <div class="chart">
              <svg
                width="389"
                height="145"
                viewBox="0 0 389 175"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <defs>
                  <linearGradient
                    id="gradientPath1"
                    x1="0%"
                    x2="100%"
                    y1="0%"
                    y2="0%"
                  >
                    <stop offset="1%" stop-color="#ffc800"></stop>
                    <stop offset="7%" stop-color="#ff694a"></stop>
                    <stop offset="40%" stop-color="orange"></stop>
                    <stop offset="60%" stop-color="#fa874b"></stop>
                    <stop offset="70%" stop-color="#e8a2ab"></stop>
                    <stop offset="90%" stop-color="#ff495c"></stop>
                  </linearGradient>
                  <linearGradient
                    id="gradientPath1b"
                    x1="0%"
                    x2="100%"
                    y1="0%"
                    y2="0%"
                  >
                    <stop offset="0%" stop-color="white"></stop>
                    <stop offset="10%" stop-color="#fa4b5b"></stop>
                    <stop offset="20%" stop-color="white"></stop>
                    <stop offset="70%" stop-color="orange"></stop>
                    <stop offset="80%" stop-color="#ffe7e1"></stop>
                  </linearGradient>
                  <linearGradient id="gradientPath2" x2="100%" y1="0%" y2="0%">
                    <stop offset="0%" stop-color="#c78484"></stop>
                    <stop offset="50%" stop-color="#ab959b"></stop>
                    <stop offset="70%" stop-color="#c78484"></stop>
                    <stop offset="80%" stop-color="#e8a2ab"></stop>
                    <stop offset="100%" stop-color="#4a3b44"></stop>
                  </linearGradient>
                  <linearGradient id="gradientPath2b" x2="100%" y1="0%" y2="0%">
                    <stop offset="0%" stop-color="#482948"></stop>
                    <stop offset="5%" stop-color="#9f3737"></stop>
                    <stop offset="15%" stop-color="#c78484"></stop>
                    <stop offset="30%" stop-color="#332a38"></stop>
                    <stop offset="50%" stop-color="#332a38"></stop>
                    <stop offset="70%" stop-color="#da4847"></stop>
                    <stop offset="85%" stop-color="#372c37"></stop>
                    <stop offset="100%" stop-color="#442b35"></stop>
                  </linearGradient>
                </defs>
                <line
                  style="--i: 1"
                  x1="3"
                  y1="162.5"
                  x2="389"
                  y2="162.5"
                  stroke-opacity="0.9"
                ></line>
                <line
                  style="--i: 2"
                  x1="3"
                  y1="125.5"
                  x2="389"
                  y2="125.5"
                  stroke-opacity="0.8"
                ></line>
                <line
                  style="--i: 3"
                  x1="3"
                  y1="88.5"
                  x2="389"
                  y2="88.5"
                  stroke-opacity="0.7"
                ></line>
                <line
                  style="--i: 4"
                  x1="3"
                  y1="51.5"
                  x2="389"
                  y2="51.5"
                  stroke-opacity="0.6"
                ></line>
                <line
                  style="--i: 5"
                  x1="3"
                  y1="14.5"
                  x2="389"
                  y2="14.5"
                  stroke-opacity="0.5"
                ></line>
                <g filter="url('#goo')" class="path1-g">
                  <path
                    class="path1"
                    d="M5.5 174.5C20.0137 109.586 20 54.9643 49.5 36C79 17.0357 140.5 101 179 93C217.5 85 230.438 40.7006 274.5 36.5C318.562 32.2994 334.5 33 372.5 21"
                    stroke="url(#gradientPath1b)"
                    stroke-width="11"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  ></path>
                  <path
                    class="path1"
                    d="M5.5 174.5C20.0137 109.586 20 54.9643 49.5 36C79 17.0357 140.5 101 179 93C217.5 85 230.438 40.7006 274.5 36.5C318.562 32.2994 334.5 33 372.5 21"
                    stroke="url(#gradientPath1)"
                    stroke-width="11"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  ></path>
                </g>
                <g filter="url('#goo')">
                  <path
                    class="path2"
                    stroke="url(#gradientPath2)"
                    d="M21.5 6C57.8366 66.5908 89.5 112.167 124.5 108C159.5 103.833 182.5 49 226 38.5C269.5 28 286.5 52.5 323.5 52.5C331.5 52.5 339 52 350 46.5"
                    stroke-width="11"
                    stroke-linecap="round"
                  ></path>
                  <path
                    class="path2"
                    stroke="url(#gradientPath2b)"
                    d="M21.5 6C57.8366 66.5908 89.5 112.167 124.5 108C159.5 103.833 182.5 49 226 38.5C269.5 28 286.5 52.5 323.5 52.5C331.5 52.5 339 52 350 46.5"
                    stroke-width="11"
                    stroke-linecap="round"
                  ></path>
                </g>
                <filter id="goo">
                  <feGaussianBlur
                    stdDeviation="2"
                    result="blur"
                    in="SourceGraphic"
                  ></feGaussianBlur>
                  <feColorMatrix
                    result="goo"
                    values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 18 -7"
                    mode="matrix"
                    in="blur"
                  ></feColorMatrix>
                </filter>
              </svg>
            </div>
            <footer>
              <span style="--i: 1" data-label="10am"></span>
              <span style="--i: 2" data-label="11am"></span>
              <span style="--i: 3" data-label="1pm"></span>
              <span style="--i: 4" data-label="3pm"></span>
              <span style="--i: 5" data-label="5pm"></span>
              <span style="--i: 6" data-label="8pm"></span>
            </footer>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="random-quote" id="meme-quote">Thoda Hash bhi LOO!!</div>

  <div class="footer">
    <p>© 2025 <a href="https://instagram.com/thodufeel" target="_blank" rel="noopener noreferrer">thodufeel</a>. All rights reserved.</p>
  </div>

  <script nonce="<?php echo htmlspecialchars(bin2hex(random_bytes(16)), ENT_QUOTES, 'UTF-8'); ?>">
    // Sanitize quotes array to prevent XSS
    const quotes = [
      <?php
        $sanitized_quotes = array_map(function($quote) {
            return '"' . htmlspecialchars($quote, ENT_QUOTES, 'UTF-8') . '"';
        }, [
            "Dil BSNL ho gaya hee kahi Bhi nahi lag raha haii.",
            "Tum bin sab vyarth pappa",
            "Unghii jaa Topaa!!",
            "Life too short jo Tamaro friend Gujarati chhe!!",
            "My dil goes bbbbbbbbbnchh*d!!",
            "Still missing , Still loving , Still watching , Still Caring ,But all in silence",
            "Hotel without 'el' is you Okayy bye",
            "Zindagi mai sabse jyada jaruri hai 'Nind' baki sab moh maya chhe!!",
            "10 baje so jana chahiye saari barbadi uske baad hi suru hoti haii.",
            "Ek tarfa hi sahi , magar pyaar toh hai , Tujhe na sahi magar mujhe toh hai.!!",
            "Dil ka signal tower down hai, call nahi lagta",
            "Tere bina zindagi ek WhatsApp status jaisi hai, temporary",
            "Chai bina subah, aur tu bina meri shaam",
            "Jio ka recharge kiya, par dil ka network abhi bhi nahi",
            "Zindagi ek meme hai, bas caption perfect chahiye",
            "Tere pyaar mein main toh 4G se 2G ho gaya",
            "Shaadi ke baad life ek endless Zoom call hai",
            "Dil se dil tak, Wi-Fi ka signal weak hai",
            "Tujhe dekha toh dil ne bola, Arre, ye toh viral hai",
            "Exams ke time dimag bolta hai, Bas ab offline ho ja",
            "Pyaar wala bug fix nahi hota, beta",
            "Zindagi ka syllabus itna lamba, aur time itna short",
            "Tere ishq mein main toh Instagram reel ban gaya",
            "Dil ka Wi-Fi on hai, par koi connect hi nahi karta",
            "Life ek biryani hai, bas thodi si mirchi kam hai",
            "Tere bin dil ka status, Do Not Disturb",
            "Pyaar mein padna easy hai, par nikalna? UPSC level",
            "Dil ka battery low hai, thodi si attention recharge kar de",
            "Zindagi mein Netflix hai, par chill kaun kare",
            "Tere smile ka filter dil pe lagta hai",
            "Jab dil toot-ta hai, toh playlist on hoti hai",
            "Tujhe milne ka plan, Google Maps bhi fail",
            "Pyaar ka notification aaya, par dil ne seen kar diya",
            "Zindagi ek auto jaisi hai, meter on par manzil nahi",
            "Tame bolta nathi toh dil ma Law Garden no night market sookhu lage",
            "Tere ishq mein main toh WhatsApp ka blue tick ban gaya",
            "Tamari smile jovo toh dil ma fafda-jalebi thai jaye",
            "Pyaar ma toh hu Surti locho jovo chhu, par tu toh Mumbai no vada pav",
            "Tame ek var bol toh, dil no thepla taiyar che",
            "Zindagi ma sukh-dukh toh khaman-dhokla jevu chhe",
            "Tane miss karu toh dil ma Garba start thai jaye",
            "Tamari yaad ma toh hu roj Patra khavanu chhu",
            "Pyaar ma toh hu Dandiya khelto, par tu toh sidha Navratri cancel kare",
            "Tame nathi toh zindagi ek khali handvo jevi",
            "Dil no dabeli masala, tame chho",
            "Tamari ek smile, ane hu toh Vastrapur lake ma dubki mari dau",
            "Pyaar ma toh hu Undhiyu banayu, par tu toh salad j khaye",
            "Tamara bina zindagi toh bas ek khichdi chhe",
            "Tame bolta nathi toh dil ma Sabarmati river vadhare sookhi jaye",
            "Tamari yaad ma toh hu roj Gathiya khavanu chhu",
            "Pyaar ma toh hu Amdavad no manek chowk, par tu toh posh mall",
            "Tame nathi toh dil no Garba pass cancel thai gayo",
            "Tamari ek muskaan, ane hu toh Kankaria lake ma boat chalavu",
            "Pyaar ma toh hu Bhajiya banayu, par tu toh French fries khaye",
            "Tame ek var reply toh karo, dil no Jalebi stock full chhe",
            "Zindagi ma tame nathi toh su Dandiya, su Navratri",
            "Tamara bina dil no Wi-Fi, Airtel 4G jevo slow chhe",
            "Tame ek var haa kaho, ane hu toh Surat ni diamond market kharidi lau",
            "Pyaar ma toh hu Khakra banayu, par tu toh pizza mangti",
            "Tamari yaad ma toh dil ma Gujarat Tourism ad chalu thai jaye",
            "Tame nathi toh zindagi ek khali Sev Usal jevi"
        ]);
        echo implode(',', $sanitized_quotes);
      ?>
    ];

    let quoteIndex = 0;
    const quoteElement = document.getElementById("meme-quote");

    function changeQuote() {
      quoteElement.classList.add("fade");
      setTimeout(() => {
        quoteIndex = (quoteIndex + 1) % quotes.length;
        quoteElement.innerText = quotes[quoteIndex];
        quoteElement.classList.remove("fade");
        quoteElement.style.animation = 'none';
        quoteElement.offsetHeight;
        quoteElement.style.animation = 'fadeQuote 0.5s ease-in-out';
      }, 500);
    }

    quoteElement.innerText = quotes[quoteIndex];
    setInterval(changeQuote, 4000);

    // Sanitize meme captions to prevent XSS
    const memeCaptions = [
      <?php
        $sanitized_captions = array_map(function($caption) {
            return '"' . htmlspecialchars($caption, ENT_QUOTES, 'UTF-8') . '"';
        }, [
            "When you ditch the study group but rush to Manek Chowk for late-night gathiya",
            "When you skip the gym but never miss a fafda-jalebi delivery from Khau Gali",
            "When you ignore your alarm but set one for the Garba night live on Insta",
            "When you reject boring lectures but binge-watch how to make perfect dhokla on YouTube",
            "When you say no to family calls but yes to Garba practice with your squad",
            "When you skip the morning meeting but join the gossip session at Law Garden",
            "When you say no to healthy salads but yes to midnight khaman from the thela",
            "When you ignore your to-do list but finish a whole season of Taarak Mehta on Hotstar"
        ]);
        echo implode(',', $sanitized_captions);
      ?>
    ];

    let captionIndex = 0;
    const memeCaptionElement = document.getElementById("meme-caption");

    function getWeekNumber() {
      const now = new Date();
      const start = new Date(now.getFullYear(), 0, 1);
      const diff = (now - start) + ((start.getTimezoneOffset() - now.getTimezoneOffset()) * 60 * 1000);
      const oneWeek = 1000 * 60 * 60 * 24 * 7;
      return Math.floor(diff / oneWeek);
    }

    function updateMemeCaption() {
      memeCaptionElement.classList.add("fade");
      setTimeout(() => {
        captionIndex = getWeekNumber() % memeCaptions.length;
        memeCaptionElement.innerText = memeCaptions[captionIndex];
        memeCaptionElement.classList.remove("fade");
        memeCaptionElement.style.animation = 'none';
        memeCaptionElement.offsetHeight;
        memeCaptionElement.style.animation = 'fadeQuote 0.5s ease-in-out';
      }, 500);
    }

    memeCaptionElement.innerText = memeCaptions[captionIndex];
    updateMemeCaption();
    setInterval(updateMemeCaption, 1000 * 60 * 60 * 24 * 7);

    // Check for status parameter and show alert
    try {
      const urlParams = new URLSearchParams(window.location.search);
      const status = urlParams.get('status');
      if (status === 'success') {
        alert("Your thought is submitted. Thank you for contributing your time!");
        // Clean the URL after showing the alert
        window.history.replaceState({}, document.title, 'index.php');
      }
    } catch (error) {
      console.error('Error processing URL parameters:', error);
    }
  </script>
</body>
</html>