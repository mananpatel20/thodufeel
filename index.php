<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>thodufeel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="image/logoo.png">
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: #3080bb;
      min-height: 100vh;
      color: #e0e0e0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 2rem;
      overflow-x: hidden;
      transition: background 0.3s ease, color 0.3s ease;
      position: relative;
    }

    /* Wave Effect */
    body::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(
        45deg,
        rgba(48, 128, 187, 0.4) 0%,
        rgba(77, 179, 255, 0.3) 50%,
        rgba(48, 128, 187, 0.4) 100%
      );
      background-size: 200% 200%;
      animation: waveFlow 15s ease-in-out infinite;
      z-index: -2;
      opacity: 0.5;
    }

    @keyframes waveFlow {
      0% {
        background-position: 0% 50%;
        transform: translateY(0);
      }
      50% {
        background-position: 100% 50%;
        transform: translateY(-10px);
      }
      100% {
        background-position: 0% 50%;
        transform: translateY(0);
      }
    }

    /* Enhanced Snow Effect */
    .snow-container {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
      pointer-events: none;
      overflow: hidden;
      perspective: 1000px;
      perspective-origin: center center;
    }

    .snowflake {
      position: absolute;
      background: rgba(255, 255, 255, 0.8);
      border-radius: 50%;
      filter: blur(0.5px);
      will-change: transform, opacity;
      animation: snowfall linear infinite;
      pointer-events: none;
      transform-style: preserve-3d;
    }

    body.light-mode .snowflake {
      background: rgba(200, 200, 200, 0.6);
    }

    @keyframes snowfall {
      0% {
        transform: translateY(-10vh) translateX(0) rotate(0deg) rotateX(0deg) rotateY(0deg);
        opacity: 1;
      }
      25% {
        transform: translateY(25vh) translateX(-5px) rotate(90deg) rotateX(45deg) rotateY(15deg);
        opacity: 0.9;
      }
      50% {
        transform: translateY(50vh) translateX(10px) rotate(180deg) rotateX(90deg) rotateY(-10deg);
        opacity: 0.8;
      }
      75% {
        transform: translateY(75vh) translateX(-5px) rotate(270deg) rotateX(135deg) rotateY(20deg);
        opacity: 0.7;
      }
      100% {
        transform: translateY(110vh) translateX(0) rotate(360deg) rotateX(180deg) rotateY(0deg);
        opacity: 0;
      }
    }

    /* Winter Flowers Effect */
    .flower-container {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
      pointer-events: none;
      overflow: hidden;
      perspective: 1000px;
      perspective-origin: center center;
    }

    .flower {
      position: absolute;
      width: 12px;
      height: 12px;
      animation: flowerFall ease-in-out infinite;
      pointer-events: none;
      transform-style: preserve-3d;
      filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
    }

    body.light-mode .flower {
      filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
    }

    .flower .center {
      position: absolute;
      top: 50%;
      left: 50%;
      width: 4px;
      height: 4px;
      background: #ffd700;
      border-radius: 50%;
      transform: translate(-50%, -50%);
      z-index: 2;
    }

    .flower .petal {
      position: absolute;
      width: 6px;
      height: 10px;
      background: linear-gradient(to bottom, #fff, #f8f8ff);
      border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
      opacity: 0.9;
      transform-origin: bottom center;
    }

    body.light-mode .flower .petal {
      background: linear-gradient(to bottom, #f0f0f0, #e8e8e8);
    }

    .flower .petal:nth-child(1) { transform: rotate(0deg) translateY(-2px); }
    .flower .petal:nth-child(2) { transform: rotate(72deg) translateY(-2px); }
    .flower .petal:nth-child(3) { transform: rotate(144deg) translateY(-2px); }
    .flower .petal:nth-child(4) { transform: rotate(216deg) translateY(-2px); }
    .flower .petal:nth-child(5) { transform: rotate(288deg) translateY(-2px); }

    @keyframes flowerFall {
      0% {
        transform: translateY(-5vh) translateX(0) rotate(0deg) rotateX(0deg) rotateY(0deg) scale(1);
        opacity: 1;
      }
      25% {
        transform: translateY(25vh) translateX(5px) rotate(90deg) rotateX(20deg) rotateY(10deg) scale(1.1);
        opacity: 0.95;
      }
      50% {
        transform: translateY(50vh) translateX(-3px) rotate(180deg) rotateX(40deg) rotateY(-5deg) scale(0.9);
        opacity: 0.85;
      }
      75% {
        transform: translateY(75vh) translateX(8px) rotate(270deg) rotateX(60deg) rotateY(15deg) scale(1.05);
        opacity: 0.75;
      }
      100% {
        transform: translateY(110vh) translateX(0) rotate(360deg) rotateX(80deg) rotateY(0deg) scale(0.8);
        opacity: 0;
      }
    }

    body.light-mode {
      background: #f0f4f8;
      color: #333;
    }

    body.light-mode::before {
      background: linear-gradient(
        45deg,
        rgba(0, 123, 255, 0.2) 0%,
        rgba(135, 206, 235, 0.3) 50%,
        rgba(0, 123, 255, 0.2) 100%
      );
      opacity: 0.4;
    }

    .index-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: calc(100vh - 4rem);
      padding-bottom: 4rem;
      position: relative;
      width: 100%;
    }

    .logo {
      font-family: 'Dancing Script', cursive;
      font-size: clamp(2.5rem, 5vw, 5rem);
      color: #f0f4f8;
      margin-bottom: 1.5rem;
      text-shadow: 0 0 10px rgba(240, 244, 248, 0.8), 0 0 20px rgba(240, 244, 248, 0.5);
      animation: glowPulse 2s ease-in-out infinite, fadeIn 1s ease-out forwards;
      letter-spacing: 1px;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 0.3rem;
      position: relative;
      z-index: 1;
    }

    body.light-mode .logo {
      color: #333;
      text-shadow: 0 0 10px rgba(0, 0, 0, 0.3), 0 0 20px rgba(0, 0, 0, 0.2);
    }

    .heart {
      font-size: clamp(1rem, 2vw, 1.2rem);
      color: #f0f4f8;
      text-shadow: 0 0 10px rgba(240, 244, 248, 0.8), 0 0 20px rgba(240, 244, 248, 0.5);
      position: absolute;
      top: -0.5rem;
      left: 50%;
      transform: translateX(-50%);
      z-index: 1;
    }

    body.light-mode .heart {
      color: #ff4d4d;
      text-shadow: 0 0 10px rgba(255, 77, 77, 0.5), 0 0 20px rgba(255, 77, 77, 0.3);
    }

    .tagline {
      font-size: clamp(0.9rem, 1.5vw, 1.2rem);
      font-weight: 500;
      margin-bottom: 2rem;
      color: #fff8e1;
      max-width: 600px;
      animation: fadeIn 1.2s ease-out 0.2s forwards;
      z-index: 1;
    }

    body.light-mode .tagline {
      color: #555;
    }

    .btn {
      background-color: #4db3ff;
      color: #f0f4f8;
      padding: 0.8rem 2rem;
      font-size: clamp(0.8rem, 1.2vw, 1rem);
      font-weight: bold;
      border: none;
      border-radius: 2rem;
      text-decoration: none;
      box-shadow: 0 0 15px rgba(77, 179, 255, 0.5);
      transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
      display: inline-block;
      animation: fadeIn 1.4s ease-out 0.4s forwards;
      position: relative;
      overflow: hidden;
      z-index: 1;
    }

    body.light-mode .btn {
      background-color: #007bff;
      color: #fff;
      box-shadow: 0 0 15px rgba(0, 123, 255, 0.5);
    }

    .btn:hover {
      background-color: #66ccff;
      transform: scale(1.1) translateY(-3px);
      box-shadow: 0 0 25px rgba(77, 179, 255, 0.8), 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    body.light-mode .btn:hover {
      background-color: #0056b3;
      box-shadow: 0 0 25px rgba(0, 86, 179, 0.8), 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(
        90deg,
        transparent,
        rgba(255, 255, 255, 0.3),
        transparent
      );
      transition: left 0.5s ease;
      z-index: -1;
    }

    .btn:hover::before {
      left: 100%;
    }

    .btn::after {
      content: '';
      position: absolute;
      inset: 0;
      border-radius: 2rem;
      border: 2px solid transparent;
      transition: border-color 0.3s ease;
      z-index: -1;
    }

    .btn:hover::after {
      border-color: rgba(255, 255, 255, 0.5);
      animation: glowBorder 1.5s infinite ease-in-out;
    }

    @keyframes glowBorder {
      0%, 100% {
        border-color: rgba(255, 255, 255, 0.5);
      }
      50% {
        border-color: rgba(255, 255, 255, 0.8);
      }
    }

    .footer {
      position: absolute;
      bottom: 1rem;
      font-size: clamp(0.7rem, 1vw, 0.9rem);
      color: #e0e0e0;
      text-shadow: 0 0 5px rgba(224, 224, 224, 0.5);
      animation: glowPulse 3s ease-in-out infinite, fadeIn 1.6s ease-out 0.6s forwards;
      z-index: 1;
    }

    body.light-mode .footer {
      color: #555;
      text-shadow: none;
    }

    .footer-link {
      color: inherit;
      text-decoration: none;
      font-weight: inherit;
      cursor: pointer;
    }

    .footer-link:hover {
      color: inherit;
      text-decoration: none;
    }

    .l {
      display: block;
      margin-bottom: 1.5em;
      font-size: 1em;
      cursor: pointer;
      position: absolute;
      top: 0.5rem;
      right: 0.5rem;
      z-index: 1000;
    }

    .l {
      background-color: rgba(0, 0, 0, 0.7);
      border-radius: 0.75em;
      box-shadow: 0.125em 0.125em 0 0.125em rgba(0, 0, 0, 0.3) inset;
      color: #fdea7b;
      display: inline-flex;
      align-items: center;
      margin: auto;
      padding: 0.15em;
      width: 3em;
      height: 1.5em;
      transition:
        background-color 0.1s 0.3s ease-out,
        box-shadow 0.1s 0.3s ease-out;
      -webkit-appearance: none;
      -moz-appearance: none;
      appearance: none;
    }

    .l:before,
    .l:after {
      content: "";
      display: block;
    }

    .l:before {
      background-color: #d7d7d7;
      border-radius: 50%;
      width: 1.2em;
      height: 1.2em;
      transition:
        background-color 0.1s 0.3s ease-out,
        transform 0.3s ease-out;
      z-index: 1;
    }

    .l:after {
      background:
        linear-gradient(transparent 50%, rgba(0, 0, 0, 0.15) 0) 0 50% / 50% 100%,
        repeating-linear-gradient(90deg, #bbb 0, #bbb, #bbb 20%, #999 20%, #999 40%)
          0 50% / 50% 100%,
        radial-gradient(circle at 50% 50%, #888 25%, transparent 26%);
      background-repeat: no-repeat;
      border: 0.25em solid transparent;
      border-left: 0.4em solid #d8d8d8;
      border-right: 0 solid transparent;
      transition:
        border-left-color 0.1s 0.3s ease-out,
        transform 0.3s ease-out;
      transform: translateX(-22.5%);
      transform-origin: 25% 50%;
      width: 1.2em;
      height: 1em;
      box-sizing: border-box;
    }
    /* Checked */
    .l:checked {
      background-color: rgba(0, 0, 0, 0.45);
      box-shadow: 0.125em 0.125em 0 0.125em rgba(0, 0, 0, 0.1) inset;
    }

    .l:checked:before {
      background-color: currentColor;
      transform: translateX(125%);
    }

    .l:checked:after {
      border-left-color: currentColor;
      transform: translateX(-2.5%) rotateY(180deg);
    }
    /* Other States */
    .l:focus {
      /* Usually an anti-A11Y practice but set to remove an annoyance just for this demo */
      outline: 0;
    }

    @media (max-width: 600px) {
      .l {
        top: 0.3rem;
        right: 0.3rem;
        font-size: 0.9em;
        width: 2.8em;
        height: 1.4em;
      }
      .l:before,
      .l:after {
        width: 1.1em;
        height: 1.1em;
      }
      .l:after {
        height: 0.9em;
      }
    }

    @keyframes glowPulse {
      0%, 100% { text-shadow: 0 0 10px rgba(240, 244, 248, 0.8), 0 0 20px rgba(240, 244, 248, 0.5); }
      50% { text-shadow: 0 0 15px rgba(240, 244, 248, 1), 0 0 30px rgba(240, 244, 248, 0.7); }
    }

    body.light-mode .logo,
    body.light-mode .footer {
      animation: fadeIn 1.6s ease-out 0.6s forwards;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .logo-bg {
      position: absolute;
      color: white;
      opacity: 0.1;
      font-family: 'Dancing Script', cursive;
      white-space: nowrap;
      pointer-events: none;
      user-select: none;
      max-width: 100%;
      overflow: hidden;
      text-overflow: ellipsis;
      z-index: 0;
    }

    body.light-mode .logo-bg {
      color: #333;
      opacity: 0.05;
    }

    .logo1 { top: 10%; left: 5%; font-size: 30px; transform: rotate(-10deg); }
    .logo2 { top: 30%; left: 20%; font-size: 45px; transform: rotate(5deg); }
    .logo3 { top: 60%; left: 10%; font-size: 35px; transform: rotate(-5deg); }
    .logo4 { top: 80%; left: 40%; font-size: 50px; transform: rotate(10deg); }
    .logo5 { top: 15%; left: 70%; font-size: 25px; transform: rotate(-7deg); }
    .logo6 { top: 50%; left: 80%; font-size: 40px; transform: rotate(12deg); }

    @media (max-width: 600px) {
      .logo-bg {
        font-size: clamp(15px, 3vw, 20px) !important;
        transform: none !important;
        left: 5% !important;
        width: 90%;
      }
      .logo1 { top: 5%; }
      .logo2 { top: 25%; }
      .logo3 { top: 45%; }
      .logo4 { top: 65%; }
      .logo5 { top: 85%; }
      .logo6 { top: 95%; }
      .btn {
        padding: 0.6rem 1.5rem;
        font-size: clamp(0.7rem, 1vw, 0.9rem);
      }
      .snowflake {
        width: 1px !important;
        height: 1px !important;
      }
      .flower {
        width: 10px !important;
        height: 10px !important;
      }
      .flower .petal {
        width: 5px !important;
        height: 8px !important;
      }
      .flower .center {
        width: 3px !important;
        height: 3px !important;
      }
    }
  </style>
</head>
<body>
  <div class="index-container">
    <input class="l" type="checkbox" id="themeToggle" />
    <div class="logo">
      <span>thodu</span>
      <span>feel</span>
      <span class="heart">♥</span>
    </div>
    <div class="tagline">Review your favorite memes. Share your thoughts, emotions, and vibes in one click!</div>
    <a href="textbox.php" class="btn">Give Your Thoughts</a>
  </div>

  <div class="logo-bg logo1">thodufeel</div>
  <div class="logo-bg logo2">thodufeel</div>
  <div class="logo-bg logo3">thodufeel</div>
  <div class="logo-bg logo4">thodufeel</div>
  <div class="logo-bg logo5">thodufeel</div>
  <div class="logo-bg logo6">thodufeel</div>

  <div class="snow-container"></div>
  <div class="flower-container"></div>

  <div class="footer">© 2025 ThoduFeel — A Vibe Sharing <a href="admin.php" class="footer-link">Platform</a></div>

  <script>
    // Theme toggle
    const themeToggle = document.getElementById('themeToggle');
    themeToggle.addEventListener('change', () => {
      document.body.classList.toggle('light-mode', themeToggle.checked);
      localStorage.setItem('theme', themeToggle.checked ? 'light' : 'dark');
    });

    // Enhanced snow creation
    function createSnow() {
      const snowContainer = document.querySelector('.snow-container');
      const numSnowflakes = window.innerWidth < 600 ? 60 : 120;
      snowContainer.innerHTML = ''; // Clear previous
      for (let i = 0; i < numSnowflakes; i++) {
        const snowflake = document.createElement('div');
        snowflake.classList.add('snowflake');
        const left = Math.random() * 100;
        const duration = Math.random() * 10 + 8; // 8-18s for slower, more realistic fall
        const delay = Math.random() * duration; // Delay up to duration
        const opacity = Math.random() * 0.5 + 0.3;
        const size = Math.random() * 5 + 1; // 1-6px
        const drift = (Math.random() - 0.5) * 40; // -20 to +20px random drift

        snowflake.style.left = left + '%';
        snowflake.style.animationDuration = duration + 's';
        snowflake.style.animationDelay = '-' + delay + 's'; // Negative delay to start immediately but staggered
        snowflake.style.opacity = opacity;
        snowflake.style.width = size + 'px';
        snowflake.style.height = size + 'px';
        // Custom drift via CSS var for end position, but since keyframes are fixed, approximate with class or just use the sway in keyframes
        snowContainer.appendChild(snowflake);
      }
    }

    // Winter flowers creation
    function createFlowers() {
      const flowerContainer = document.querySelector('.flower-container');
      const numFlowers = window.innerWidth < 600 ? 20 : 40;
      flowerContainer.innerHTML = ''; // Clear previous
      for (let i = 0; i < numFlowers; i++) {
        const flower = document.createElement('div');
        flower.classList.add('flower');
        const left = Math.random() * 100;
        const duration = Math.random() * 20 + 15; // Slower fall: 15-35s
        const delay = Math.random() * duration;
        const size = Math.random() * 6 + 6; // 6-12px
        const sway = (Math.random() - 0.5) * 30; // Gentle sway

        flower.style.left = left + '%';
        flower.style.animationDuration = duration + 's';
        flower.style.animationDelay = '-' + delay + 's';
        flower.style.fontSize = size + 'px'; // Scale via font-size for consistency
        flower.style.opacity = Math.random() * 0.4 + 0.4;

        // Create petals and center
        const center = document.createElement('div');
        center.classList.add('center');
        flower.appendChild(center);

        for (let j = 0; j < 5; j++) {
          const petal = document.createElement('div');
          petal.classList.add('petal');
          flower.appendChild(petal);
        }

        flowerContainer.appendChild(flower);
      }
    }

    window.onload = () => {
      const savedTheme = localStorage.getItem('theme');
      if (savedTheme === 'light') {
        document.body.classList.add('light-mode');
        themeToggle.checked = true;
      }
      createSnow();
      createFlowers();
    };

    // Disable right-click
    document.addEventListener('contextmenu', (e) => {
      e.preventDefault();
    });

    // Disable copy
    document.addEventListener('copy', (e) => {
      e.preventDefault();
      alert('Copying is disabled on this page.');
    });

    // Respawn snow and flowers on resize
    window.addEventListener('resize', () => {
      createSnow();
      createFlowers();
    });
  </script>
</body>
</html>