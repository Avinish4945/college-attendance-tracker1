<?php
// Start the session
session_start();

// ✅ InfinityFree Database Connection
$servername = "sql112.infinityfree.com";      // Host from InfinityFree
$username   = "if0_40351921";                 // MySQL username
$password   = "24cseaiml067";                 // MySQL password
$dbname     = "if0_40351921_attendance_db";   // MySQL database name

// Connect to database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("<h3 style='color:red; text-align:center;'>⚠️ Database Connection Failed: " . $conn->connect_error . "</h3>");
}

// ✅ Login logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll = $_POST['roll'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM students WHERE ROLL='$roll' AND PASSWORD='$pass'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['student_roll'] = $roll;
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<h3 style='color:red; text-align:center;'>❌ Invalid Roll or Password</h3>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Login | Attendance Tracker</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #89f7fe, #66a6ff);
      margin: 0;
      padding: 0;
    }
    .header-banner {
      background: linear-gradient(90deg, #004e92, #000428);
      color: white;
      text-align: center;
      padding: 15px;
    }
    .header-banner h1 {
      margin: 0;
      font-size: 22px;
    }
    .header-banner p {
      margin: 5px 0;
      font-size: 14px;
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
      outline: none;
    }
    input:focus {
      border-color: #66a6ff;
      box-shadow: 0 0 5px #66a6ff;
    }
    button {
      width: 95%;
      padding: 10px;
      background: linear-gradient(90deg, #56ab2f, #a8e063);
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      transform: scale(1.05);
      background: linear-gradient(90deg, #a8e063, #56ab2f);
    }
    footer {
      text-align: center;
      color: white;
      margin-top: 50px;
      font-size: 13px;
    }
  </style>
</head>
<body>
  <!-- Trademark Header -->
  <div class="header-banner">
    <h1>🎓 JSS Academy of Technical Education, Noida</h1>
    <p>Department of Computer Science & Engineering</p>
    <p><strong>Project:</strong> College Attendance Tracker</p>
    <p>👨‍💻 Developed By: Avinish Kumar, Aryan Nigam, Aryan Singh, Aryan Yadav</p>
  </div>

  <div class="login-box">
    <h2>👨‍🎓 Student Login</h2>
    <form method="post">
      <input type="text" name="roll" placeholder="Enter Roll Number" required><br>
      <input type="password" name="password" placeholder="Enter Password" required><br>
      <button type="submit">Login</button>
    </form>
  </div>

  <footer>
    © 2025 JSS Academy | Made with ❤️ by Team JSS
  </footer>
</body>
</html>
