<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'book_store';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "SELECT * FROM books";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Library</title>
  <link rel="stylesheet" href="page4.css">
</head>
<body>
  <div class="library-header">
    <div class="library-title">
      <img src="Laybrari.png" alt="Library Icon" class="library-icon">
      <h1>Library</h1>
    </div>
    <div class="logo">
      <img src="imoge.jpg" alt="Book Store Logo">
    </div>
  </div>

  <div class="books-container">
    <?php while($book = $result->fetch_assoc()): ?>
      <div class="book-card">
      <img src="<?= htmlspecialchars($book['imge_path']) ?>" alt="<?= htmlspecialchars($book['title']) ?>">
      <p class="book-title"><?= $book['title'] ?></p>
        <a href="<?= $book['file_path'] ?>" target="_blank" class="read-button">Read</a>
      </div>
    <?php endwhile; ?>
  </div>

  <footer class="bottom-nav">
    <a href="2ndPage.html" class="nav-icon"><span>Home</span></a>
    <a href="Page4.php" class="nav-icon"><span>Library</span></a>
    <a href="LastPage.php" class="nav-icon"><span>Search</span></a>
  </footer>
</body>
</html>

