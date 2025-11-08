<?php
session_start();

// ✅ InfinityFree Database Connection
$servername = "sql112.infinityfree.com";
$username   = "if0_40351921";
$password   = "24cseaiml067";
$dbname     = "if0_40351921_attendance_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("⚠️ Database Connection Failed: " . $conn->connect_error);
}

// ✅ Check Admin Login
if (!isset($_SESSION['admin_user'])) {
    header("Location: admin_login.php");
    exit();
}

// ✅ Add Student
if (isset($_POST['add_student'])) {
    $roll = $_POST['roll'];
    $name = $_POST['name'];
    $pass = $_POST['password'];
    $check = $conn->query("SELECT * FROM students WHERE ROLL='$roll'");
    if ($check->num_rows == 0) {
        $conn->query("INSERT INTO students (ROLL, NAME, PASSWORD, PRESNT_DAYS, TOTAL_DAYS) VALUES ('$roll', '$name', '$pass', 0, 0)");
        echo "<script>alert('✅ Student added successfully!');</script>";
    } else {
        echo "<script>alert('⚠️ Roll number already exists!');</script>";
    }
}

// ✅ Mark Attendance
if (isset($_POST['add_present'])) {
    $roll = $_POST['roll'];
    $conn->query("UPDATE students SET PRESNT_DAYS = PRESNT_DAYS + 1, TOTAL_DAYS = TOTAL_DAYS + 1 WHERE ROLL='$roll'");
}
if (isset($_POST['add_total'])) {
    $roll = $_POST['roll'];
    $conn->query("UPDATE students SET TOTAL_DAYS = TOTAL_DAYS + 1 WHERE ROLL='$roll'");
}
if (isset($_POST['reset'])) {
    $conn->query("UPDATE students SET PRESNT_DAYS=0, TOTAL_DAYS=0");
}

// ✅ Delete Student
if (isset($_POST['delete_student'])) {
    $roll = $_POST['roll'];
    $conn->query("DELETE FROM students WHERE ROLL='$roll'");
    echo "<script>alert('🗑️ Student deleted successfully!');</script>";
}

// ✅ Fetch All Students
$result = $conn->query("SELECT * FROM students ORDER BY ROLL ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teacher Dashboard | Attendance Tracker</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ffecd2, #fcb69f);
      margin: 0;
      padding: 0;
    }
    .header {
      background: linear-gradient(90deg, #000428, #004e92);
      color: white;
      padding: 15px;
      text-align: center;
    }
    table {
      width: 90%;
      margin: 30px auto;
      border-collapse: collapse;
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }
    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }
    th {
      background-color: #004e92;
      color: white;
    }
    tr:nth-child(even) { background-color: #f2f2f2; }
    button {
      padding: 6px 12px;
      border: none;
      border-radius: 6px;
      color: white;
      cursor: pointer;
      transition: 0.3s;
    }
    .add { background: #43a047; }
    .total { background: #1e88e5; }
    .reset { background: #e53935; }
    .delete { background: #c62828; }
    button:hover { transform: scale(1.05); }
    .footer {
      text-align: center;
      margin: 20px;
      color: #333;
      font-size: 14px;
    }
    .add-form {
      width: 350px;
      margin: 20px auto;
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }
    .add-form input {
      width: 90%;
      padding: 8px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    .add-form button {
      background: #0077b6;
      width: 95%;
      padding: 8px;
      border: none;
      color: white;
      font-weight: bold;
      border-radius: 6px;
      cursor: pointer;
    }
    .add-form button:hover { background: #0096c7; }
  </style>
</head>
<body>
  <div class="header">
    <h1>👩‍🏫 Teacher Dashboard</h1>
    <p>Manage Student Attendance</p>
  </div>

  <!-- ✅ Add Student Form -->
  <div class="add-form">
    <h3>➕ Add New Student</h3>
    <form method="post">
      <input type="text" name="roll" placeholder="Enter Roll Number" required><br>
      <input type="text" name="name" placeholder="Enter Student Name" required><br>
      <input type="password" name="password" placeholder="Set Password" required><br>
      <button type="submit" name="add_student">Add Student</button>
    </form>
  </div>

  <!-- ✅ Students Table -->
  <table>
    <tr>
      <th>Roll</th>
      <th>Name</th>
      <th>Present Days</th>
      <th>Total Days</th>
      <th>Actions</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?php echo $row['ROLL']; ?></td>
        <td><?php echo $row['NAME']; ?></td>
        <td><?php echo $row['PRESNT_DAYS']; ?></td>
        <td><?php echo $row['TOTAL_DAYS']; ?></td>
        <td>
          <form method="post" style="display:inline;">
            <input type="hidden" name="roll" value="<?php echo $row['ROLL']; ?>">
            <button type="submit" name="add_present" class="add">+1 Present</button>
            <button type="submit" name="add_total" class="total">+1 Total</button>
            <button type="submit" name="delete_student" class="delete" onclick="return confirm('Are you sure you want to delete this student?');">🗑️ Delete</button>
          </form>
        </td>
      </tr>
    <?php } ?>
  </table>

  <!-- ✅ Reset All -->
  <form method="post" style="text-align:center; margin-top:20px;">
    <button type="submit" name="reset" class="reset">🔄 Reset All Attendance</button>
  </form>

  <div class="footer">
    © 2025 JSS Academy | Developed by Team JSS 💙
  </div>
</body>
</html>
