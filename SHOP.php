<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Fruitzy - Orange Juice</title>
  <link rel="stylesheet" href="product.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Georgia&family=Roboto&display=swap" rel="stylesheet">
  <style>
    /* === Your existing styles remain unchanged === */
    * {
      margin: 0; 
      padding: 0;
      box-sizing: border-box; 
    }

    body, html {
      min-height: 100%;
      font-family: 'Georgia', serif;
      background: radial-gradient( circle,  #ffffff,#41e102);
      color: black;
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 25px 50px;
    }

    .logo {
      font-size: 1.8rem;
      font-weight: bold;
    }
    .logo span {
      display: block;
      font-size: 0.8rem;
      font-family: 'Roboto', sans-serif;
    }

    .navbar nav a {
      margin: 0 15px;
      text-decoration: none;
      color: black;
      font-size: 1.5rem;
    }

    .search {
      font-size: 1.5rem;
      cursor: pointer;
    }

    .product-page {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 40px 60px;
      height: calc(100vh - 200px); /* adjusted for footer */
    }

    .arrow {
      background: none;
      border: none;
      font-size: 2.5rem;
      cursor: pointer;
      color: black;
    }

    .info {
      max-width: 40%;
    }

    .juice-name {
      font-size: 4rem;
      font-weight: 900;
      margin-bottom: 20px;
    }

    .juice-desc {
      font-size: 1.1rem;
      line-height: 1.6;
      margin-bottom: 30px;
    }

    .controls {
      display: flex;
      align-items: center;
      gap: 15px;
      margin-bottom: 20px;
    }

    .icon {
      font-size: 1.4rem;
    }

    .price {
      font-size: 1.2rem;
      font-weight: bold;
    }

    .quantity {
      display: flex;
      align-items: center;
      border: 2px solid black;
      border-radius: 5px;
      overflow: hidden;
    }

    .quantity button {
      padding: 5px 12px;
      border: none;
      background: none;
      font-size: 1.2rem;
      cursor: pointer;
    }

    .quantity input {
      width: 40px;
      text-align: center;
      font-size: 1rem;
      border: none;
      outline: none;
    }

    .buy-btn {
      background-color: #ffee58;
      border: 2px solid #d4af37;
      padding: 12px 25px;
      font-weight: bold;
      font-size: 1rem;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }

    .buy-btn:hover {
      background-color: #ffeb3b;
    }

    .juice-image img {
      max-width: 350px;
    }

    .search-container {
      position: relative;
      display: inline-block;
    }
    .search-container:hover .search-box {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .search-box {
      opacity: 0;
      visibility: hidden;
      position: absolute;
      top: 30px;
      right: 0;
      background: white;
      padding: 10px;
      border-radius: 5px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
      transition: all 0.3s ease;
      transform: translateY(-10px);
    }

    .search-box input {
      padding: 5px;
      width: 200px;
      font-size: 1rem;
    }

    .cart-container {
      position: relative;
      margin-left: 20px;
      display: inline-block;
    }

    .cart-icon {
      font-size: 1.5rem;
      cursor: pointer;
    }

    .cart-dropdown {
      position: absolute;
      top: 30px;
      right: 0;
      background: black;
      color: white;
      padding: 10px;
      width: 270px;
      border-radius: 5px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
      transition: all 0.3s ease;
      transform: translateY(-10px);
      opacity: 0;
      visibility: hidden;
    }

    .cart-container:hover .cart-dropdown {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .fade {
      opacity: 0;
      transition: opacity 0.5s ease;
    }

    .fade.show {
      opacity: 1;
    }

    .cart-item {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      flex-direction: column;
      margin-bottom: 8px;
    }

    .remove-btn {
      background: none;
      border: none;
      color: red;
      cursor: pointer;
      font-size: 0.9rem;
      align-self: flex-end;
    }

    .total {
      font-weight: bold;
      margin-top: 10px;
      text-align: right;
    }

    .status-label {
      font-size: 0.85rem;
      color: #ccc;
      margin-top: 2px;
    }

    footer {
      background-color: #ffffff;
      color: black;
      text-align: center;
      padding: 20px;
      font-family: 'Georgia', serif;
      font-size: 0.95rem;
      border-top: 2px solid #ffffff;
    }

    footer a {
      color: #ff0080;
      text-decoration: none;
    }

    footer a:hover {
      text-decoration: underline;
    }

    .signout-wrapper {
  position: fixed;
  bottom: 100px; /* adjust to move up/down */
  right: 30px;    /* adjust to move more inward */
  z-index: 1000;
}

.signout-btn {
  background-color: #ffffff;
  color: rgb(3, 3, 3);
  border: none;
  padding: 5px 25px;
  border-radius: 6px;
  font-size: 1rem;
  cursor: pointer;
  font-weight: bold;
  transition: background-color 0.3s ease;
}

.signout-btn:hover {
  background-color: #a5ff60;
}



  </style>
</head>
<body>
  <header class="navbar">
    <div class="logo">FRUITZY <span>DRINKSLECIOUS</span></div>
    <nav>
      <a href="PRODUCTS.html">Shop All</a>   
      <a href="fruitsonly.html">Fruits</a>
      <a href="vegies.html">Vegetables</a>
    
    </nav>
    <div class="search-container">
      <div class="search">🔍</div>
      <div class="search-box" id="searchBox">
        <input type="text" placeholder="Search juice..." oninput="filterSearch(this.value)" />
      </div>
    </div>
    <div class="cart-container">
      <div class="cart-icon">🛒</div>
      <div class="cart-dropdown" id="cartItems">
        <p><strong>Cart</strong></p>
        <ul id="cartList" style="list-style: none; padding-left: 0;"></ul>
        <div class="total" id="cartTotal">Total: ₱0</div>
      </div>
        

    </div>

  </header>

  <main class="product-page fade show" id="productContainer">
    <button class="arrow left" onclick="prevProduct()">&#8592;</button>
    <section class="info">
      <h1 class="juice-name" id="juiceName"></h1>
      <p class="juice-desc" id="juiceDesc"></p>
      <div class="controls">
        
        
        <span class="price" id="juicePrice"></span>
        <div class="quantity">
          <button class="minus" onclick="changeQty(-1)">-</button>
          <input type="text" id="qty" value="1" readonly />
          <button class="plus" onclick="changeQty(1)">+</button>
        </div>
      </div>
      <button class="buy-btn" onclick="addToCart()">Buy</button>
    </section>
    <section class="juice-image">
      <img id="juiceImage" alt="Juice Image" />
    </section>
    <button class="arrow right" onclick="nextProduct()">&#8594;</button>
  </main>
<div class="signout-wrapper">
  <button class="signout-btn" onclick="signOut()"> <a href="landingpage.html">Sign Out</a></button>
</div>

  <footer>
    <p><strong>Fruitzy Drinkslecious</strong> &copy; 2025. All rights reserved.</p>
    <p>Freshly blended | Naturally sweet | <a href="contactus.html">Contact Us | <a href="aboutus.html">About Us</a></p>
  </footer>

  <script>
    const products = [
      {
        name: "Orange",
        desc: "Carrot juice is loaded with vitamin A and is high in vitamins C and K. It also contains plant compounds called carotenoids, which act as antioxidants.",
        price: "₱131",
        image: "orange.png"
      },
      {
        name: "Strawberry",
        desc: "Strawberry juice is rich in antioxidants and vitamin C. It supports skin health and may boost immunity.",
        price: "₱150",
        image: "strawberry.png"
      },
      {
        name: "Mango",
        desc: "Mango juice is deliciously sweet and packed with vitamins A and C. Great for refreshing tropical vibes.",
        price: "₱140",
        image: "mango.png"
      },
      {
        name: "Carrots",
        desc: "Carrot juice is loaded with vitamin A and is high in vitamins C and K. It also contains plant compounds called carotenoids, which act as antioxidants.",
        price: "₱150",
        image: "carrots.png"
      },
      {
        name: "Lettuce",
        desc: "Lettuce health benefits includes inducing sleep, fighting inflammation, fighting bacterias and fungal, keeping you hydrated, helps improve memory retention, helps preserve cognitive function, helps control anxiety, a rich source of omega 3 fatty acids, promotes muscle development, support weight loss, offers skin care benefits, and support pregnancy development.",
        price: "₱145",
        image: "lettuce.webp"
      },
      {
        name: "Cucumber",
        desc: "Cucumber juice is a fantastic, low-calorie way to stay hydrated, boost your antioxidant intake, and enjoy a host of other health advantages.",
        price: "₱145",
        image: "cocumber.png"
      }
    ,
    
    ];

    let current = 0;
    let cart = [];

    function updateProduct() {
      const container = document.getElementById('productContainer');
      container.classList.remove('show');
      setTimeout(() => {
        const p = products[current];
        document.getElementById('juiceName').textContent = p.name;
        document.getElementById('juiceDesc').textContent = p.desc;
        document.getElementById('juicePrice').textContent = p.price;
        document.getElementById('juiceImage').src = p.image;
        document.getElementById('juiceImage').alt = `${p.name} Juice`;
        container.classList.add('show');
      }, 300);
    }

    function nextProduct() {
      current = (current + 1) % products.length;
      updateProduct();
    }

    function prevProduct() {
      current = (current - 1 + products.length) % products.length;
      updateProduct();
    }

    function changeQty(val) {
      const input = document.getElementById('qty');
      let currentVal = parseInt(input.value);
      currentVal += val;
      if (currentVal < 1) currentVal = 1;
      input.value = currentVal;
    }

    function filterSearch(query) {
      const found = products.find(p => p.name.toLowerCase().includes(query.toLowerCase()));
      if (found) {
        current = products.indexOf(found);
        updateProduct();
      }
    }

    function addToCart() {
      const qty = parseInt(document.getElementById('qty').value);
      const product = products[current];
      const price = parseInt(product.price.replace("₱", ""));
      const existing = cart.find(item => item.name === product.name);
      if (existing) {
        existing.qty += qty;
      } else {
        cart.push({ name: product.name, qty, price });
      }
      updateCartView();
    }

    function removeFromCart(index) {
      cart.splice(index, 1);
      updateCartView();
    }

    function updateCartView() {
      const list = document.getElementById('cartList');
      const totalEl = document.getElementById('cartTotal');
      list.innerHTML = '';
      let total = 0;
      cart.forEach((item, index) => {
        const li = document.createElement('li');
        li.className = 'cart-item';
        li.innerHTML = `
          <div>
            <div><strong>${item.name}</strong> - x${item.qty}</div>
            <div class="status-label">Status: <span style="color: #0f0;">Being processed</span></div>
          </div>
          <button class='remove-btn' onclick='removeFromCart(${index})'>Remove</button>
        `;
        list.appendChild(li);
        total += item.qty * item.price;
      });
      totalEl.textContent = `Total: ₱${total}`;
    }

    updateProduct();
    function signOut() {
  alert("You have been signed out.");
  // Optionally redirect to login/home page:
  // window.location.href = 'login.html';
}

  </script>
</body>
</html>
