<?php
session_start();





?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
<header>
  <div class="header-content">
  <div class="logo">
      <img src="./php/matin.png" alt="متین" style="height: 70px;">
    </div>
    <nav>
      
      <a class="home-icon" href="./index.php">
        <svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 0 24 24" width="40px" fill="#ff9800">
          <path d="M0 0h24v24H0z" fill="none"/>
          <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
        </svg>
      </a>
      
      <a href="menu.php">منو</a>
      <?php if(isset($_SESSION['user_type']) && $_SESSION['user_type'] === "admin"): ?>
        <a href="./admin_prodoct.php">ادمین</a>
      <?php endif; ?>
      
    
    
    <a class="oz" href="./shop.php"><svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 0 24 24" width="40px" fill="#ff9800"><path d="M0 0h24v24H0z" fill="none"/><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg></a>
    <?php if(isset($_SESSION['state_login']) && $_SESSION['state_login'] === true): ?>
        <a class="oz" href="./logout.php">خروج از سایت</a>
      <?php else: ?>
        <a class="oz" href="./register.php">ورود/عضویت </a>
        </nav>
      <?php endif; ?>
    
  </div>
</header>