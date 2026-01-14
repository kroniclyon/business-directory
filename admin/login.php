<?php
require_once "../includes/functions.php";

if (isset($_POST['login'])) {
    $username = sanitize($conn, $_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login | Business Directory</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
  body { background: linear-gradient(135deg,#6b73ff,#000dff); }
  .card { transition: transform .3s ease, box-shadow .3s ease; }
  .card:hover { transform: translateY(-8px); box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
</style>
</head>
<body class="flex items-center justify-center h-screen font-sans">
<div class="w-full max-w-md p-6 bg-white rounded-xl shadow-lg animate-fade-in">
    <h2 class="text-center text-3xl font-bold mb-6 text-indigo-600">Admin Login</h2>
    <?php if(isset($error)): ?>
      <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST" class="space-y-4">
        <div>
            <label class="block font-medium text-gray-700">Username</label>
            <input type="text" name="username" required class="w-full p-2 border rounded focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block font-medium text-gray-700">Password</label>
            <input type="password" name="password" required class="w-full p-2 border rounded focus:ring-2 focus:ring-indigo-500">
        </div>
        <button name="login" class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition">Login</button>
        <div class="mt-4 text-center">
    <a href="../index.php" class="inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
        ← Back to Directory
    </a>
</div>

    </form>
</div>
<script>
document.querySelector('.animate-fade-in').classList.add('opacity-0');
setTimeout(() => document.querySelector('.animate-fade-in').classList.remove('opacity-0'), 100);
</script>
</body>
</html>
