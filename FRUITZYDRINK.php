<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FRUITZY - Drinkslecious</title>
  <style>
    * {
      margin: 0;
      padding: 0; 
      box-sizing: border-box;
    }
    body, html {
      width: 100%;
      height: 100%;
      font-family: 'Georgia', serif;
    }
    .hero {
      width: 100%;
      height: 100vh;
      background: radial-gradient(circle, #ffcc00 0%, #ff3300 80%);
      padding: 30px 60px;
      display: flex;
      flex-direction: column;
    }
    .navbar {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 100px;
      font-size: 1.2rem;
      font-weight: 500;
      color: black; 
      margin-bottom: 60px;
      position: relative;
      z-index: 10;
    }
    .dropdown {
      position: relative;
    }
    .dropdown .nav-item {
      cursor: pointer;
      padding: 5px 10px;
    }
    a.nav-item {
      text-decoration: none;
      color: black;
      padding: 5px 10px;
      cursor: pointer;
    }
    .dropdown-content {
      opacity: 0;
      visibility: hidden;
      position: absolute;
      top: 40px;
      left: 50%;
      transform: translateX(-50%) translateY(-10px);
      background-color: #fff3cd;
      min-width: 160px;
      box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
      padding: 10px 0;
      border-radius: 10px;
      z-index: 99;
      transition: all 0.3s ease;
    }
    .dropdown-content a {
      color: black;
      padding: 10px 20px;
      text-decoration: none;
      display: block;
      font-weight: 500;
    }
    .dropdown-content a:hover {
      background-color: #ffe680;
    }
    .dropdown:hover .dropdown-content {
      opacity: 1;
      visibility: visible;
      transform: translateX(-50%) translateY(0);
    }
    .dropdown-products {
      opacity: 0;
      visibility: hidden;
      position: absolute;
      top: 45px;
      left: 50%;
      transform: translateX(-50%) translateY(-10px);
      background-color: #fff3cd;
      padding: 25px;
      width: 600px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      border-radius: 16px;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      z-index: 99;
      transition: all 0.3s ease;
    }
    .dropdown:hover .dropdown-products {
      opacity: 1;
      visibility: visible;
      transform: translateX(-50%) translateY(0);
    }
    .product {
      text-align: center;
      font-size: 0.9rem;
      color: #333;
    }
    .product img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 8px;
    }
    .product p {
      margin: 0;
      font-weight: 500;
      font-size: 0.85rem;
      line-height: 1.2;
    }
    .main {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .left {
      max-width: 40%;
    }
    .title {
      font-size: 5rem;
      font-weight: 900;
      letter-spacing: 1px;
      color: black;
    }
    .subtitle {
      font-size: 1.3rem;
      margin-top: 10px;
      font-weight: 500;
    }
    .cta {
      margin-top: 40px;
      padding: 15px 35px;
      font-size: 1.1rem;
      font-weight: bold;
      background-color: #ffe680;
      border: 2px solid #cfa900;
      border-radius: 25px;
      cursor: pointer;
      transition: background-color 0.3s, transform 0.2s;
    }
    .cta:hover {
      background-color: #ffd633;
      transform: scale(1.05);
    }
    @keyframes float {
      0% { transform: translateY(0); }
      50% { transform: translateY(-15px); }
      100% { transform: translateY(0); }
    }
    .right img {
      max-height: 400px;
      animation: float 3s ease-in-out infinite;
    }
    .modal {
      display: none;
      position: fixed;
      z-index: 9999;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
      animation: fadeIn 0.3s ease;
    }
    .modal-content {
      background-color: #fffbe6;
      margin: 10% auto;
      padding: 30px 40px;
      border-radius: 15px;
      width: 350px;
      position: relative;
      animation: popup 0.3s ease;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }
    @keyframes popup {
      from {
        opacity: 0;
        transform: scale(0.9);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }
    .close {
      position: absolute;
      right: 15px;
      top: 10px;
      font-size: 28px;
      font-weight: bold;
      color: #333;
      cursor: pointer;
    }
    .modal-content h2 {
      margin-bottom: 20px;
      text-align: center;
    }
    .modal-content label {
      display: block;
      margin: 10px 0 5px;
      font-weight: 600;
    }
    .modal-content input {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin-bottom: 15px;
    }
    .modal-content button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 25px;
      background-color: #ffe680;
      color: #000;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s, transform 0.2s;
    }
    .modal-content button:hover {
      background-color: #ffd633;
      transform: scale(1.03);
    }
    .switch-form {
      text-align: center;
      margin-top: 15px;
    }
    .switch-form a {
      color: #cc6600;
      text-decoration: none;
      font-weight: bold;
    }
    .switch-form a:hover {
      text-decoration: underline;
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
  </style>
</head>
<body>
  <div class="hero">

    <!-- Navbar -->
    <div class="navbar">
      <div class="dropdown">
        <span class="nav-item">EXPLORE</span>
        <div class="dropdown-content">
          <a href="aboutus.html">About Us</a>
          <a href="contactus.html">Contact Us</a>
        </div>
      </div>

      <a class="nav-item" href="insight.html">INSIGHTS</a>

      <div class="dropdown">
        <span class="nav-item">SHOP NOW</span>
        <div class="dropdown-products">
          <div class="product"><img src="orange.png" alt="Orange Juice" /><p>Orange Juice</p></div>
          <div class="product"><img src="watermelon.png" alt="Apple Juice" /><p>watermelon Juice</p></div>
          <div class="product"><img src="carrots.png" alt="Grape Juice" /><p>carrots Juice</p></div>
          <div class="product"><img src="lemon.png" alt="Lemon Juice" /><p>Lemon Juice</p></div>
          <div class="product"><img src="mango.png" alt="Mango Juice" /><p>Mango Juice</p></div>
          <div class="product"><img src="kiwi.png" alt="Pineapple Juice" /><p>Kiwi Juice</p></div>
          <div class="product"><img src="lettuce.webp" alt="Grape Juice" /><p>Lettuce Juice</p></div>
          <div class="product"><img src="dragon.png" alt="Lemon Juice" /><p>Dragon Juice</p></div>
          <div class="product"><img src="strawberry.png" alt="Mango Juice" /><p>Strawberry Juice</p></div>
          <div class="product"><img src="cocumber.png" alt="Pineapple Juice" /><p>CucumberJuice</p></div>
          <div class="product"><img src="green apple.png" alt="Pineapple Juice" /><p>Green Apple Juice</p></div>
           <div class="product"><img src="tomato.png" alt="Pineaapple Juice" /><p>Tomato Juice</p></div>
        </div>
      </div>
    </div>  

    <!-- Main Content -->
    <div class="main">
      <div class="left">
        <h1 class="title">FRUITZY</h1>
        <p class="subtitle">DRINKSLECIOUS</p>
        <button class="cta">TRY NOW</button>
      </div>
      <div class="right">
        <img src="fruitzy.png" alt="Fruit Image" />
      </div>
    </div>
  </div>

  <!-- Modals -->
  <div class="modal" id="newUserModal">
    <div class="modal-content">
      <span class="close" onclick="closeModal('newUserModal')">&times;</span>
      <h2>New User Registration</h2>
      <form>
        <label for="new-username">Username:</label>
        <input type="text" id="new-username" name="new-username" required>
        <label for="new-password">Password:</label>
        <input type="password" id="new-password" name="new-password" required>
        <label for="new-address">Address:</label>
        <input type="text" id="new-address" name="new-address" required>
        <button type="submit">Sign Up</button>
      </form>
      <p class="switch-form">Already have an account? <a href="#" onclick="switchToLogin()">Login here</a></p>
    </div>
  </div>

  <div class="modal" id="loginModal">
    <div class="modal-content">
      <span class="close" onclick="closeModal('loginModal')">&times;</span>
      <h2>Login</h2>
      <form>
        <label for="login-username">Username:</label>
        <input type="text" id="login-username" name="login-username" required>
        <label for="login-password">Password:</label>
        <input type="password" id="login-password" name="login-password" required>
        <button type="button" onclick="location.href='PRODUCTS.html'">Login</button>
      </form>
    </div>
  </div>

  <!-- Scripts -->
  <script>
    const tryNowBtn = document.querySelector(".cta");
    const newUserModal = document.getElementById("newUserModal");
    const loginModal = document.getElementById("loginModal");

    tryNowBtn.addEventListener("click", function () {
      newUserModal.style.display = "block";
    });

    function closeModal(modalId) {
      document.getElementById(modalId).style.display = "none";
    }

    function switchToLogin() {
      newUserModal.style.display = "none";
      loginModal.style.display = "block";
    }

    window.onclick = function (event) {
      if (event.target === newUserModal) {
        newUserModal.style.display = "none";
      } else if (event.target === loginModal) {
        loginModal.style.display = "none";
      }
    };
  </script>
</body>
</html>
