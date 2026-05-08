<?php
session_start();
    include "../includes/config.php";
    include "../includes/functions.php";
// Get the current page from the URL
$current_page = basename($_SERVER['PHP_SELF'], ".php"); // Get the filename without extension

if(!isset($_SESSION["admin"])){
    header("location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <title>Modern Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    
    <!-- Fontawesome Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/line-awesome/1.3.0/line-awesome/css/line-awesome.min.css">

    <!-- Include jQuery and SweetAlert -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
         <!-- DataTables CSS -->
      <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css"> 
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css"> 
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    
    <!-- AOS Links -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</head>
<body>
   <input type="checkbox" id="menu-toggle">
    <div class="sidebar">
        <div class="side-header">
            <h3>T<span>asty Reps</span></h3>
        </div>
        
        <div class="side-content">
            <div class="profile">
                <div class="profile-img bg-img" style="background-image: url(img/profile.png)"></div>
                <h4><?= $_SESSION["admin"] ?></h4>
                <small>Administrator</small>
            </div>

            <div class="side-menu">
                <ul>
                    <li>
                       <a href="index.php" class="<?php echo $current_page == 'index'? 'active': ''; ?>">
                            <span class="las la-home"></span>
                            <small>Dashboard</small>
                        </a>
                    </li>
                    <!--<li>
                       <a href="" class="<?php echo $current_page == 'profile'? 'active': ''; ?>">
                            <span class="las la-user-alt"></span>
                            <small>Profile</small>
                        </a>
                    </li>-->
                    <li>
                       <a href="recipes.php" class="<?php echo $current_page == 'recipes'? 'active': ''; ?>">
                            <span class="las la-utensils"></span>
                            <small>Recipes</small>
                        </a>
                    </li>
                    <li>
                       <a href="categories.php" class="<?php echo $current_page == 'categories'? 'active': ''; ?>">
                            <span class="las la-list"></span>
                            <small>Categories</small>
                        </a>
                    </li>
                    <li>
                       <a href="reviews.php" class="<?php echo $current_page == 'reviews'? 'active': ''; ?>">
                            <span class="las la-star"></span>
                            <small>Reviews</small>
                        </a>
                    </li>
                    <li>
                       <a href="users.php" class="<?php echo $current_page == 'users'? 'active': ''; ?>">
                            <span class="las la-users"></span>
                            <small>Users</small>
                        </a>
                    </li>
                    <!--<li>
                       <a href="customers.php" class="<?php echo $current_page == 'customers'? 'active': ''; ?>">
                            <span class="las la-users"></span>
                            <small>Users</small>
                        </a>
                    </li>
                    <li>
                       <a href="subscribers.php" class="<?php echo $current_page == 'subscribers'? 'active': ''; ?>">
                            <span class="las la-envelope"></span>
                            <small>Subscribers</small>
                        </a>
                    </li>-->
                </ul>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        
        <header>
            <div class="header-content">
                <label for="menu-toggle">
                    <span class="las la-bars"></span>
                </label>
                
                <div class="header-menu">
                    <!--<label for="">
                        <span class="las la-search"></span>
                    </label>-->
                    
                    <!-- <div class="notify-icon">
                        <span class="las la-envelope"></span>
                        <span class="notify">4</span>
                    </div>
                    
                    <div class="notify-icon">
                        <span class="las la-bell"></span>
                        <span class="notify">3</span>
                    </div> -->
                    
                    <p style="color:var(--color-dark)"><?= $_SESSION["admin"] ?></p>
                    <div class="user">
                        <div class="bg-img" style="background-image: url(img/profile.png)"></div>
                        <a href="logout.php" style="color:var(--color-dark)"><span class="las la-power-off"></span>
                        <span>Logout</span></a>
                    </div>
                </div>
            </div>
        </header>