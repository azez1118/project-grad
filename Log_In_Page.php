<?php
session_start();

// اتصال بقاعدة البيانات
$host = 'localhost';
$db = 'login_db';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('فشل الاتصال بقاعدة البيانات: ' . $conn->connect_error);
}

// مصفوفات للأخطاء
$signup_errors = [];
$login_errors = [];

// التحقق من أي فورم انضغط
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['signup'])) {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        $sql = "INSERT INTO user (name, email, password, role) VALUES ('$name', '$email', '$password', 'user')";
        if ($conn->query($sql) === TRUE) {
            $signup_success = "تم إنشاء الحساب بنجاح! قم بتسجيل الدخول الآن ✅";
        } else {
            $signup_errors[] = "خطأ أثناء إنشاء الحساب: " . $conn->error;
        }
    }

    if (isset($_POST['login'])) {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        $sql = "SELECT * FROM user WHERE email='$email' AND password='$password'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION['email'] = $email;
            $_SESSION['username'] = $row['name']; // مهم لعرض الاسم في الصفحة
            header("Location: 2ndPage.php");
            exit();
        } else {
            $login_errors[] = "خطأ في البريد الإلكتروني أو كلمة المرور.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
  <link rel="stylesheet" href="Style_Log_In_Page.css" />
  <title>Login Page | Caged coder</title>
</head>

<body>
  <div class="container" id="container">
    <!-- تسجيل -->
    <div class="form-container sign-up">
      <form method="POST" action="">
        <?php if (!empty($signup_errors)) foreach ($signup_errors as $error) echo "<p style='color:red;'>$error</p>"; ?>
        <?php if (!empty($signup_success)) echo "<p style='color:green;'>$signup_success</p>"; ?>
        <h1>Create Account</h1>
        <div class="social-icons">
          <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
          <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
          <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
        </div>
        <span>or use your email for registration</span>
        <input type="text" name="name" placeholder="Name" required />
        <input type="email" name="email" placeholder="Email" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit" name="signup">Sign Up</button>
      </form>
    </div>

    <!-- دخول -->
    <div class="form-container sign-in">
      <form method="POST" action="">
        <?php if (!empty($login_errors)) foreach ($login_errors as $error) echo "<p style='color:red;'>$error</p>"; ?>
        <h1>Sign In</h1>
        <div class="social-icons">
          <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
          <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
          <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
        </div>
        <span>or use your email password</span>
        <input type="email" name="email" placeholder="Email" required />
        <input type="password" name="password" placeholder="Password" required />
        <a href="#">Forget Your Password?</a>
        <button type="submit" name="login">Sign In</button>
      </form>
    </div>

    <div class="toggle-container">
      <div class="toggle">
        <div class="toggle-panel toggle-left">
          <h1>Welcome Back!</h1>
          <p>Enter your personal details to use all of site features</p>
          <button class="hidden" id="login">Sign In</button>
        </div>
        <div class="toggle-panel toggle-right">
          <img src="WhatsApp Image 2025-04-15 at 10.56.31 PM.jpeg" alt="Image" height="150px" width="200px">
          <h2><b>Welcome to our Book Store & Library</b></h2>
          <p><b>Register to learn something new</b></p>
          <button class="hidden" id="register">Sign Up</button>
        </div>
      </div>
    </div>
  </div>

  <script src="JavaScript.js"></script>
</body>
</html>
