<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'book_store';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$searchResults = '';
if (isset($_GET['q']) && !empty($_GET['q'])) {
  $q = $conn->real_escape_string($_GET['q']);
  $sql = "SELECT * FROM books WHERE title LIKE '%$q%' OR author LIKE '%$q%' OR category LIKE '%$q%'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    while ($book = $result->fetch_assoc()) {
      $searchResults .= "
        <div class='book-card'>
          <img src='{$book['img_path']}' alt='{$book['title']}'>
          <h3>{$book['title']}</h3>
          <p><strong>Author:</strong> {$book['author']}</p>
          <p><strong>Category:</strong> {$book['category']}</p>
          <a href='{$book['file_path']}' target='_blank' class='read-button'>📖 Open PDF</a>
        </div>
      ";
    }
  } else {
    $searchResults = "<p class='no-results'>No results found</p>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Book Search</title>
  <link rel="stylesheet" href="styleLAST.css">
</head>
<body>

<div class="top-bar">
  <div class="search-title">
    <img src="https://img.icons8.com/ios-filled/50/ffff66/search.png" class="search-icon"/>
    <span class="search-label">Search</span>
  </div>
  <img src="imoge.jpg" class="logo">
</div>

<form class="search-box" method="get" action="">
  <input type="text" name="q" class="search-input" placeholder="Search Books..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
  <button type="submit" class="search-button">🔍</button>
</form>

<div class="results">
  <?= $searchResults ?>
</div>

<footer class="bottom-nav">
  <a href="2ndPage.html" class="nav-icon"><span>Home</span></a>
  <a href="Page4.php" class="nav-icon"><span>Library</span></a>
  <a href="LastPage.php" class="nav-icon"><span>Search</span></a>
</footer>

</body>
</html>
