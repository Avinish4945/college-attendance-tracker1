<?php
session_start();

// ✅ InfinityFree Database Connection
$servername = "sql112.infinityfree.com";
$username   = "if0_40351921";
$password   = "24cseaiml067";
$dbname     = "if0_40351921_attendance_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("<h3 style='color:red; text-align:center;'>⚠️ Database Connection Failed: " . $conn->connect_error . "</h3>");
}

// ✅ Login logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE USERNAME='$user' AND PASSWORD='$pass'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['admin_user'] = $user;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "<h3 style='color:red; text-align:center;'>❌ Invalid Username or Password</h3>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teacher Login | Attendance Tracker</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #fbc2eb, #a6c1ee);
      margin: 0;
      padding: 0;
    }
    .header-banner {
      background: linear-gradient(90deg, #141E30, #243B55);
      color: white;
      text-align: center;
      padding: 15px;
    }
    .login-box {
      background: white;
      width: 350px;
      margin: 60px auto;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
      text-align: center;
    }
    input {
      width: 90%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    button {
      width: 95%;
      padding: 10px;
      background: linear-gradient(90deg, #ff6a00, #ee0979);
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover { transform: scale(1.05); }
    footer {
      text-align: center;
      color: white;
      margin-top: 50px;
      font-size: 13px;
    }
  </style>
</head>
<body>
  <div class="header-banner">
    <h1>🎓 JSS Academy of Technical Education, Noida</h1>
    <p>Department of Computer Science & Engineering</p>
    <p><strong>Teacher Login Panel</strong></p>
  </div>

  <div class="login-box">
    <h2>👩‍🏫 Teacher Login</h2>
    <form method="post">
      <input type="text" name="username" placeholder="Enter Username" required><br>
      <input type="password" name="password" placeholder="Enter Password" required><br>
      <button type="submit">Login</button>
    </form>
  </div>

  <footer>
    © 2025 JSS Academy | Made with ❤️ by Team JSS
  </footer>
</body>
</html>
