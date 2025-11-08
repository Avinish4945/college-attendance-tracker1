<?php 
include('connect.php'); 
session_start(); 

if(!isset($_SESSION['student_roll'])){
  header('Location: login.php');
  exit;
}
$roll = $_SESSION['student_roll'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard | Attendance Tracker</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ff9a9e, #fad0c4);
      margin: 0;
      padding: 0;
    }
    .header-banner {
      background: linear-gradient(90deg, #141e30, #243b55);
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
    .card {
      background: white;
      width: 400px;
      border-radius: 20px;
      box-shadow: 0 0 20px rgba(0,0,0,0.2);
      padding: 30px;
      text-align: center;
      margin: 60px auto;
      animation: fadeIn 1s ease;
    }
    h2 {
      color: #333;
    }
    table {
      margin: 20px auto;
      border-collapse: collapse;
      width: 100%;
    }
    th, td {
      padding: 10px;
      text-align: center;
    }
    th {
      background-color: #0077b6;
      color: white;
      border-radius: 10px 10px 0 0;
    }
    td {
      background: #f0f0f0;
    }
    .percent {
      font-size: 24px;
      font-weight: bold;
      color: #0077b6;
    }
    .comment {
      font-size: 18px;
      margin-top: 15px;
      padding: 10px;
      border-radius: 10px;
      transition: 0.3s;
    }
    .good { background: #c8e6c9; color: #2e7d32; }
    .average { background: #fff9c4; color: #f9a825; }
    .low { background: #ffcdd2; color: #c62828; }
    button {
      background:#0077b6; color:white; border:none; padding:10px 20px;
      border-radius:8px; margin-top:15px; cursor:pointer; font-weight:600;
    }
    button:hover { background:#023e8a; }
    @keyframes fadeIn {
      from {opacity:0; transform: translateY(-20px);}
      to {opacity:1; transform: translateY(0);}
    }
    footer {
      text-align:center;
      margin-top:30px;
      color:#333;
      font-size:13px;
    }
  </style>
</head>
<body>

  <!-- Trademark Header -->
  <div class="header-banner">
    <h1>🎓 JSS Academy of Technical Education, Noida</h1>
    <p>Department of Computer Science & Engineering</p>
    <p><strong>Project:</strong> College Attendance Tracker</p>
    <p>👨‍💻 Developed By: AVINISH KUMAR, ARYAN NIGAM, ARYAN SINGH, ARYAN YADAV</p>
  </div>

  <div class="card">
    <h2>📋 My Attendance Report</h2>

    <?php
    $sql = "SELECT * FROM students WHERE ROLL='$roll'";
    $res = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($res);

    $percent = ($row['TOTAL_DAYS'] == 0) ? 0 : round(($row['PRESNT_DAYS'] * 100 / $row['TOTAL_DAYS']),2);

    if ($percent >= 90) {
        $comment = "Bhai tu to attendance topper hai! 🌟";
        $class = "good";
    } elseif ($percent >= 75) {
        $comment = "Bhai tu safe zone me hai 😎 — Chill maar!";
        $class = "average";
    } elseif ($percent >= 50) {
        $comment = "Bhai ab thoda dhyan de lecture me! 📚";
        $class = "average";
    } elseif ($percent > 0) {
        $comment = "Bhai tu to ekdum ‘Proxy King’ lagta hai 🤣";
        $class = "low";
    } else {
        $comment = "Bhai class me aata hi nahi kya? 😭";
        $class = "low";
    }
    ?>

    <table>
      <tr><th>Roll</th><th>Name</th></tr>
      <tr><td><?php echo $row['ROLL']; ?></td><td><?php echo $row['NAME']; ?></td></tr>
      <tr><th>Total Days</th><th>Presnt Days</th></tr>
      <tr><td><?php echo $row['TOTAL_DAYS']; ?></td><td><?php echo $row['PRESNT_DAYS']; ?></td></tr>
    </table>

    <p class="percent">Attendance: <?php echo $percent; ?>%</p>
    <div class="comment <?php echo $class; ?>"><?php echo $comment; ?></div>

    <form method="post">
      <button name="logout">Logout</button>
    </form>

    <?php
    if(isset($_POST['logout'])){
      session_destroy();
      echo "<script>window.location='login.php';</script>";
    }
    ?>
  </div>

  <footer>
    © 2025 JSS Academy | Made with ❤️ by Team JSS (AVINISH, ARYAN NIGAM, ARYAN SINGH, ARYAN YADAV)
  </footer>
</body>
</html>
