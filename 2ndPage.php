<?php
session_start();
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Library Home</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="logo-container">
    <img src="imoge.jpg" alt="Book Store Logo">
  </div>

  <div class="header">
    <img src="https://cdn-icons-png.flaticon.com/512/1946/1946436.png" alt="home icon">
    <h1>Home</h1>
  </div>

  <div class="user">
    <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="user">
    <p><?= htmlspecialchars($username) ?></p>
  </div>

  <div class="stats">
    <div><h2>3</h2><p>Read</p></div>
    <div><h2>2</h2><p>Complete</p></div>
    <div><h2>5</h2><p>Target<br>Year</p></div>
  </div>

  <div class="book-section">
    <h3>It’s maybe interest to you</h3>
    <div class="books-wrapper">
      <div class="books" id="books">
        <!-- مجموعة الكتب -->
        <div class="book">
          <img src="book 1.png" alt="Book1">
          <p>Why We Sleep</p>
          <p>89.00 SR</p>
          <button>Add</button>
        </div>
        <div class="book">
          <img src="Book2.png" alt="Book2">
          <p>The Mountain</p>
          <p>46.00 SR</p>
          <button>Add</button>
        </div>
        <div class="book">
          <img src="book3.png" alt="Book3">
          <p>Gentle Reminder</p>
          <p>51.00 SR</p>
          <button>Add</button>
        </div>
        <div class="book">
          <img src="Book4.png" alt="Book4">
          <p>The Strength</p>
          <p>63.00 SR</p>
          <button>Add</button>
        </div>
        <div class="book">
          <img src="Book6.png" alt="Book5">
          <p>Atomic Habits</p>
          <p>59.00 SR</p>
          <button>Add</button>
        </div>
        <div class="book">
          <img src="book7.png" alt="Book6">
          <p>Subtle Art</p>
          <p>42.00 SR</p>
          <button>Add</button>
        </div>
      </div>
      <button class="arrow-button" onclick="nextBooks()">➜</button>
    </div>
  </div>

  <script src="script.js"></script>
  
  <footer class="bottom-nav">
    <a href="2ndPage.php" class="nav-icon"><span>Home</span></a>
    <a href="page4.php" class="nav-icon"><span>Library</span></a>
    <a href="LastPage.php" class="nav-icon"><span>Search</span></a>
  </footer>

</body>
</html>
