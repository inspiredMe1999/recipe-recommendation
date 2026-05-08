<?php
    // Get the current page from the URL
$current_page = basename($_SERVER['PHP_SELF'], ".php"); // Get the filename without extension
?>
<!DOCTYPE html>
<html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recipe Recommendation System</title>

  <link rel="stylesheet" href="./css/reset.css">
  <!-- <link rel="stylesheet" href="./css/style.css"> -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/line-awesome/1.3.0/line-awesome/css/line-awesome.min.css">
  
<!-- Fontawesome Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" />
  
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
    <!-- AOS Links -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
  <style>
    * {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  text-decoration: none;
  list-style: none;
  outline: none;
  border: none;
  font-family: "Roboto", sans-serif;
  //transition: 0.2s linear;
}
:root {
  --theme: #ff8c42; 
  --bg:  #1e1e1e;
  --black:  #2c2c2c;
  --card: #2a2a2a;
  --white: #fff;
  --text: #eee;
}
.light-theme {
  --black: #fff;
  --white: black;
  --bg: #f8f9fb;
  --card: #fff;
  --text: #333;
}
html {
  font-size: 62.5%;
  overflow-x: hidden;
  scroll-padding-top: 9rem;
  scroll-behavior: smooth;
}
html::-webkit-scrollbar {
  width: 0.8rem;
}
html::-webkit-scrollbar-track {
  background: transparent;
}
html::-webkit-scrollbar-thumb {
  background: var(--black);
  border-radius: 5rem;
}
    body {
  font-family: 'Poppins', sans-serif;
  line-height: 1.6;
  color: var(--text);
  background-color: var(--bg);
}

/* Theme Variables */
body.light-mode {
  --black: #fff;
  --white: black;
  --bg: #f8f9fb;
  --card: #fff;
  --text: #333;
}

body.dark-mode {
  --theme: #ff8c42; 
  --bg:  #1e1e1e;
  --black:  #2c2c2c;
  --card: #2a2a2a;
  --white: #fff;
  --text: #eee;
}
header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 2rem;
  background-color: var(--black);
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
  position: sticky;
  left:0;
  top:0;
  z-index: 100;
  width:100%;
}

.logo {
  font-size: 2.4rem;
  font-weight: bold;
  color: var(--theme);
}

nav {
  display: flex;
  align-items:center;
  gap: 2rem;
}

nav a , .mobile-nav a{
  text-decoration: none;
  color: var(--text);
  font-weight: 500;
  transition: color 0.3s;
  font-size:1.6rem;
  position:relative;
}
.mobile-nav a {
    padding:2rem;
}
nav a.active, .mobile-nav a.active {
    color:var(--theme);
}
.mobile-nav a.active:before {
    content: "";
    background:var(--theme);
    width:.5rem;
    height:100%;
    position:absolute;
    left:0;
    top:0;
}
nav a:hover, .mobile-nav a:hover, .dropdown-toggle:hover {
  color: var(--theme);
}

/* Dropdown Base Style */
.dropdown {
  position: relative;
  cursor: pointer;
  /* margin-left:2rem; */
}

.dropdown-toggle {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  font-size:1.6rem;
  font-weight: 500;
  /* padding:2rem; */
}

.dropdown-container {
  display: none;
  flex-direction: column;
  background-color: var(--bg);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
  //border: 1px solid #333;
  //padding: 1rem 0;
  border-radius: 10px;
  z-index: 1000;
  margin:auto .5rem;
}

/* Desktop dropdown absolute */
@media screen and (min-width: 768px) {
  nav .dropdown-container {
    position: absolute;
    top: 100%;
    left: 0;
    width: 18rem;
  }

  nav .dropdown:hover .dropdown-container {
    display: flex;
  }
}

/* Mobile dropdown as block under category */
@media screen and (max-width: 767px) {
  .mobile-nav .dropdown-container {
    display: none;
    //padding-left: 1.5rem;
    flex-direction: column;
  }

  .mobile-nav .dropdown.open .dropdown-container {
    display: flex;
  }
}

/* Hover or click highlight */
.dropdown-container a {
  padding: 1rem;
  text-decoration: none;
  color: var(--text);
  border-bottom:1px solid lightgray;
}
.dropdown-container a:last-child {
    border-bottom:0;
}

.dropdown-container a:hover {
  background-color: var(--black);
}
.header-actions {
    display:flex;
    align-items:center;
    gap:1rem;
}
.menu-toggle {
  display: none;
  font-size: 2.4rem;
  cursor: pointer;
}
.search-toggle {
    font-size: 2.3rem;
  cursor: pointer;
}

header .search-form {
  position: absolute;
  top: 115%;
  right: 7%;
  width: min(98%, 70rem);
  transform: scaleY(0);
  transform-origin: top;
  
  transition:.1s linear;
}
header .search-form form {
    display: flex;
  align-items: center;
  height: 5rem;
  background: var(--white);
  display: flex;
  align-items: center;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  border-radius:10px;
}
header .search-form.active {
  transform: scaleY(1);
}
header .search-form input {
  width: 100%;
  height: 100%;
  padding: 1rem;
  font-size: 1.6rem;
  color: black;
}

/* ========== TOGGLE SWITCH ========== */
/*.theme-toggle {
  position: fixed;
  top: 1rem;
  right: 1rem;
  z-index: 1000;
}*/

.switch {
  display: inline-block;
  width: 4.5rem;
  height: 2.3rem;
  background-color: #ccc;
  border-radius: 2.3rem;
  position: relative;
  cursor: pointer;
}

.switch .slider {
  position: absolute;
  height: 1.9rem;
  width: 1.9rem;
  background-color: var(--black);
  border-radius: 50%;
  top: 2px;
  left: 2px;
  transition: all 0.3s;
}

#themeSwitch:checked + .switch {
  background-color: gray;
}

#themeSwitch:checked + .switch .slider {
  transform: translateX(2.3rem);
}
#themeSwitch {
    display:none;
}

.mobile-nav {
  position: fixed;
  top: 0;
  left: -100%;
  height: 100vh;
  width: 70%;
  padding:3rem 0;
  background: var(--black);
  box-shadow: 2px 0 8px rgba(0, 0, 0, 0.3);
  transition: left 0.3s ease-in-out;
  display: flex;
  flex-direction: column;
  //gap: 2.5rem;
  z-index: 200;
}

.mobile-nav.active {
  left: 0;
}

.cta-buttons button {
  margin-top: 1rem;
  padding: 0.5rem 1rem;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-size:1.6rem;
}

.login-btn {
  background: transparent;
  border: 1px solid var(--theme);
  color: var(--theme);
}

.signup-btn {
  background: var(--theme);
  color: #fff;
}

#hero {
  background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('uploads/img/recipe-bg.jpeg');
  background-size:cover;
  background-position:right;
  background-repeat:no-repeat;
  padding: 3rem;
  display:flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  color: #fff;
  min-height: 100vh;
  min-height:100dvh;
}

.hero h1 {
  font-size: clamp(4rem, 5vw, 6rem);
  margin-bottom: 1rem;
}

.hero p {
  font-size: clamp(1.6rem, 3vw, 1.re8m);
  margin-bottom: 2rem;
}

.hero button {
  padding: 1rem 2rem;
  font-size: 1.6rem;
  background: var(--theme);
  color: #fff;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  transition: background 0.3s;
}
.hero button a {
  color: #fff;
}
.hero button:hover {
  background:var(--theme);
}


.search-bar input {
  padding: 1rem;
  width: 60%;
  max-width: 40rem;
  border: none;
  border-radius: 5px 0 0 5px;
}

.search-form button {
  padding: 1rem 1.5rem;
  border: none;
  background: var(--theme);
  color: #fff;
  border-radius: 0 10px 10px 0;
  cursor: pointer;
  height:inherit;
  font-size:1.6rem;
}

section {
  padding: 2.5rem;
}
section h2 {
    font-size: clamp(2.5rem, 5vw, 3rem);
    text-align:center;
    color: var(--theme);
    margin:1rem 0 2rem;
}
section h4, section h3 {
    font-size: clamp(1.8rem, 5vw, 2.3rem);
}

section p {
    font-size: clamp(1.5rem, 5vw, 1.7rem);
}
.features, .howitworks, .popular-recipes {
    display: grid;
  grid-template-columns: repeat(auto-fit, minmax(30rem, 1fr));
  gap: 2.5rem;
}
.popular-recipes:has(.card:nth-last-child(-n + 3)) {
  grid-template-columns: repeat(auto-fit, minmax(30rem, 30rem));
  /* justify-self: center; */
    /* justify-self: center; */
  }

.feature, .step{
  background: var(--card);
  padding: 2rem;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
  position:relative;
  transition:.3s linear;
  height:16rem;
}
.step-icon {
  font-size: 2rem;
  margin-bottom: 1rem;
  color: var(--theme)
}
.feature:hover, .step:hover, .card:hover {
  transform: translateY(-5px);
}

.feature-icon {
  position: absolute;
  top: -10px;
  right: -10px;
  font-size: 2rem;
  color: #fff;
  background-color: var(--theme);
  border-radius: 50%;
  box-shadow: 0 2px 5px rgba(0,0,0,0.3);
  width:4rem;
  height:4rem;
  line-height:4rem;
  text-align:center;
  
}
.card {
    background: var(--card);
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
  transition:.3s linear;
}
.card .img {
  width: 100%;
  height: 25rem;
  position:relative;
}
.card img {
    height:100%;
    width:100%;
    border-radius:10px 10px 0 0;
    object-fit:cover;
}
.rating {
    margin:.5rem 0;
}
.rating .fa {
  color: gold;
  font-size: 1.6rem;
  margin: .8rem;
  margin-left: 0;
}

.card-body {
  padding: 1.5rem;
  text-align: left;
}

.card-body h3 {
  margin: .7rem 0;
  font-size: clamp(1.8rem, 5vw, 2.3rem);
  letter-spacing:1px;
}

.card .icons {
  text-align: center;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%) scale(0);
}
.card:hover .icons {
  transform: translate(-50%, -50%) scale(1);
}
.card:hover img{
  filter: brightness(0.5);
}
.card .icons i {
  width: 5rem;
  height: 5rem;
  line-height: 5rem;
  border-radius:3px;
  color: gray;
  border: 1px solid white;
  text-align: center;
  font-size: 2rem;
  margin: 0.5rem;
  background-color: white;
}
.card .icons i:hover {
  background: var(--theme);
  color: white;
}
.card .icons i.fa-heart {
    color:red;
}
.card .extra {
    display:flex;
    gap:2rem;
}
.card .extra span {
    font-size:1.4rem;
}
.card .category {
    padding: .5rem 1rem;
    margin:1.5rem 0;
  background: var(--theme);
  color: #fff;
  border-radius:10px;
  font-size:1.2rem;
}
.no-comment, .no-recipe, .no-recommend, .no-favorite {
    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
    gap:2rem
}

.no-comment > div, .no-recipe > div, .no-recommend > div, .no-favorite > div {
    width:15rem;
    height:15rem;
}
.no-comment > div img, .no-recipe > div img, .no-recommend > div img, .no-favorite > div img {
    width:100%;
    height:100%;
    object-fit:cover;
}
.no-comment p, .no-recipe p, .no-recommend p, .no-favorite p {
    color:gray;
}

#get-started {
  text-align: center;
  background: var(--black);
  padding:10rem 2rem;
}

#get-started h2 {
  margin-bottom: 1.5rem;
  font-size: clamp(2.5rem, 5vw, 3.5rem);
  color:var(--text);
}

#get-started button {
  background: var(--theme);
  color: #fff;
  border: none;
  padding: 1rem 1.5rem;
  font-size: 1.6rem;
  border-radius: 5px;
  cursor: pointer;
}

footer {
  background: var(--theme);
  color: white;
  padding: 2rem;
  text-align: center;
  font-size:1.6rem;
}

@media (max-width: 768px) {
  nav {
    display: none;
  }
  .menu-toggle {
    display: block;
  }
  .dropdown-toggle {
    padding:2rem;
  }

  #hero h1 {
    font-size: 4rem;
  }

  #hero p {
    font-size: 1.6rem;
  }
  header .search-form {
    width: 90%;
    right: 1rem;
  }
  .feature, .step {
    height:12rem;
  }
  .popular-recipes:has(.card:nth-last-child(-n + 3)) {
  grid-template-columns: repeat(auto-fit, minmax(30rem, 30rem));
  /* justify-self: center; */
    /* justify-self: center; */
  }
}

@media (max-width: 450px) {
  html {
    font-size: 50%;
  }
  .popular-recipes:has(.card:nth-last-child(-n + 3)) {
    justify-self: center;
  }
}

@media (max-width: 991px) {
  html {
    font-size: 55%;
  }
  .header {
    padding: 1rem 1.5rem;
  }
  
}

  </style>
</head><body>
  <header>
    <a href="index.php"><div class="logo"><i class="fa fa-hamburger"></i> Tasty Reps</div></a>
    
    <!-- Desktop Navigation -->
<nav>
  <a href="index.php" class="<?php echo $current_page == 'index'? 'active': ''; ?>"><i class="fas fa-home"></i> Home</a>
  <a href="recipes.php" class="<?php echo $current_page == 'recipes'? 'active': ''; ?>"><i class="fas fa-utensils"></i> Recipes</a>
  <?php if(isset($_SESSION["user_id"])) {?>
  <a href="favorites.php" class="<?php echo $current_page == 'favorites'? 'active': ''; ?>"><i class="fas fa-heart"></i> My Favourites</a>
  
  <a href="preferences.php" class="<?php echo $current_page == 'preferences'? 'active': ''; ?>"><i class="fas fa-sliders-h"></i> Preferences</a>
  
  <a href="recommendations.php" class="<?php echo $current_page == 'recommendations'? 'active': ''; ?>"><i class="fas fa-book"></i> Recommendations</a>
  <?php } ?>
  <div class="dropdown">
    <div class="dropdown-toggle" onclick="toggleDropdown(this)">
      <i class="fas fa-list"></i> Categories <i class="fas fa-chevron-down"></i>
    </div>
    <div class="dropdown-container">
    <?php
      $sql = "SELECT category_id, name FROM categories ORDER BY name ASC";
      $result = mysqli_query($conn, $sql);

      if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              $category_id = encryptor("encrypt", $row["category_id"]);
              
              echo "<a href='category.php?auth_id=$category_id'>" . htmlspecialchars($row['name']) . "</a>";
          }
      } else {
          echo "<a href=''>No categories available</a>";
      }
    ?>
    </div>
  </div>
<?php 
      if(!isset($_SESSION["user_id"])) {?>
  <div class="cta-buttons">
    <a href="login.php"><button class="login-btn">Log In</button></a>
      
    <a href="register.php"><button class="signup-btn">Sign Up</button></a>
  </div>
  <?php } else { ?>
        <a href="logout.php">Log out</a>
  <?php } ?>
</nav>

<div class="header-actions">
    
    
<div class="theme-toggle">
  <input type="checkbox" id="themeSwitch" />
  <label for="themeSwitch" class="switch">
    <span class="slider"></span>
  </label>
</div>
    
    <div class="search-toggle" id="search-btn">
      <i class="fas fa-search"></i>
    </div>
    <div class="menu-toggle" id="menuToggle">
      <i class="fas fa-bars"></i>
    </div>
</div>  

    <div class="search-form">
    <form action="./search.php" method="GET">
        <input type="search" name="query" id="search-box" placeholder="Search for recipe by ingredients and meals...">
        <button type="submit">Search</button>
    </form>
</div>

<!-- Mobile Navigation -->
<div class="mobile-nav" id="mobileNav">
    
  <a href="index.php" class="<?php echo $current_page == 'index'? 'active': ''; ?>"><i class="fas fa-home"></i> Home</a>
  <a href="recipes.php" class="<?php echo $current_page == 'recipes'? 'active': ''; ?>"><i class="fas fa-utensils"></i> Recipes</a>
  <?php 
      if(isset($_SESSION["user_id"])) {?>
  
  <a href="favorites.php" class="<?php echo $current_page == 'favorites'? 'active': ''; ?>"><i class="fas fa-star"></i> My Favorites</a>
  
  <a href="preferences.php" class="<?php echo $current_page == 'preferences'? 'active': ''; ?>"><i class="fas fa-sliders-h"></i> Preferences</a>
  <a href="recommendations.php" class="<?php echo $current_page == 'recommendations'? 'active': ''; ?>"><i class="fas fa-book"></i> Recommendations</a>
  <?php } ?>
  
  <div class="dropdown">
    <div class="dropdown-toggle" onclick="toggleDropdown(this)">
      <i class="fas fa-list"></i> Categories <i class="fas fa-chevron-down"></i>
    </div>
    <div class="dropdown-container">
    <?php
      $sql = "SELECT category_id, name FROM categories ORDER BY name ASC";
      $result = mysqli_query($conn, $sql);

      if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              $category_id = encryptor("encrypt", $row["category_id"]);
              
              echo "<a href='category.php?auth_id=$category_id'>" . htmlspecialchars($row['name']) . "</a>";
          }
      } else {
          echo "<a href=''>No categories available</a>";
      }
    ?>
    </div>
  </div>
<?php 
      if(!isset($_SESSION["user_id"])) {?>
    <a href="login.php"><i class="fa fa-sign-in"></i> Log In</a>
    <a href="register.php"><i class="fa fa-pen-to-square"></i> Sign Up</a>
  
  <?php } else { ?>
        <a href="logout.php"><i class="fa fa-sign-in"></i> Log out</a>
  <?php } ?>
</div>
  </header>  
  