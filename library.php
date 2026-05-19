<?php
$conn = new mysqli("localhost", "root", "", "book_store");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$result = $conn->query("SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Library</title>
  <style>
    .book-card {
      background: #333;
      color: white;
      padding: 20px;
      margin: 10px;
      display: inline-block;
      width: 250px;
      text-align: center;
      border-radius: 10px;
    }
    a.button {
      display: inline-block;
      padding: 10px;
      background: yellow;
      color: black;
      text-decoration: none;
      border-radius: 5px;
    }
  </style>
</head>
<body>
  <h1 style="color: white;">📚 Library</h1>
  <?php while($row = $result->fetch_assoc()): ?>
    <div class="book-card">
      <h2><?= $row['title'] ?></h2>
      <p><strong>Author:</strong> <?= $row['author'] ?></p>
      <a class="button" href="<?= $row['file_path'] ?>" target="_blank">قراءة</a>
    </div>
  <?php endwhile; ?>
</body>
</html>
