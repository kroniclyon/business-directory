<?php
require_once "../includes/functions.php";

// Prevent registration if already logged in
if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit();
}

$message = "";

if (isset($_POST['register'])) {
    $username = sanitize($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    // Validate fields
    if (empty($username) || empty($password) || empty($confirm)) {
        $message = "<div class='bg-red-100 text-red-700 p-3 rounded mb-3'>All fields are required!</div>";
    } elseif ($password !== $confirm) {
        $message = "<div class='bg-red-100 text-red-700 p-3 rounded mb-3'>Passwords do not match!</div>";
    } else {
        // Check if username exists
        $stmt = $conn->prepare("SELECT * FROM admins WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $message = "<div class='bg-yellow-100 text-yellow-700 p-3 rounded mb-3'>Username already exists!</div>";
        } else {
            // Hash and insert
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $hashed);
            $stmt->execute();

            $message = "<div class='bg-green-100 text-green-700 p-3 rounded mb-3'>Admin registered successfully! <a href='login.php' class='underline text-indigo-600'>Login here</a>.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register Admin | Business Directory</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
  body { background: linear-gradient(135deg,#667eea,#764ba2); }
  .card { transition: all .3s ease; }
  .card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); }
</style>
</head>
<body class="flex items-center justify-center min-h-screen font-sans">
<div class="w-full max-w-md bg-white rounded-xl shadow-lg p-6 card">
    <h2 class="text-center text-3xl font-bold mb-4 text-indigo-600">Register Admin</h2>
    <?= $message ?>
    <form method="POST" class="space-y-4">
        <div>
            <label class="block font-medium text-gray-700 mb-1">Username</label>
            <input type="text" name="username" class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500" required>
        </div>
        <div>
            <label class="block font-medium text-gray-700 mb-1">Password</label>
            <input type="password" name="password" class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500" required>
        </div>
        <div>
            <label class="block font-medium text-gray-700 mb-1">Confirm Password</label>
            <input type="password" name="confirm" class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500" required>
        </div>
        <button name="register" class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition">Register</button>
        <p class="text-sm text-center text-gray-500 mt-3">Already have an account? 
          <a href="login.php" class="text-indigo-600 hover:underline">Login</a>
        </p>
    </form>
</div>
</body>
</html>
