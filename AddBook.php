<?php
$host = 'localhost';
$db = 'book_store';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $file_path = $_POST['file_path']; // مثال: pdfs/book1.pdf

    $sql = "INSERT INTO books (title, author, description, category, file_path) 
            VALUES ('$title', '$author', '$description', '$category', '$file_path')";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Book added successfully!";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>
