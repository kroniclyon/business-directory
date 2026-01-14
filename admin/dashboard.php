<?php
require_once "../includes/functions.php";
checkLogin();
$businesses = $conn->query("SELECT * FROM businesses ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard | Business Directory</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
.card { transition: transform .3s ease, box-shadow .3s ease; }
.card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.15);}
</style>
</head>
<body class="bg-gray-100 min-h-screen">
<nav class="bg-indigo-600 text-white p-4 flex justify-between items-center">
  <h1 class="text-xl font-bold">Business Directory</h1>
  <a href="logout.php" class="bg-red-500 hover:bg-red-600 transition px-4 py-2 rounded">Logout</a>
</nav>

<div class="container mx-auto mt-8">
    <div class="flex justify-between mb-4">
        <h2 class="text-2xl font-semibold text-gray-700">All Businesses</h2>
        <a href="add_business.php" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded transition">+ Add Business</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php while($row = $businesses->fetch_assoc()): ?>
        <div class="card bg-white p-4 rounded-lg shadow">
            <?php if($row['image']): ?>
            <img src="../<?= $row['image'] ?>" class="rounded mb-3 w-full h-40 object-cover" alt="<?= $row['name'] ?>">
            <?php endif; ?>
            <h3 class="text-xl font-bold text-indigo-600"><?= $row['name'] ?></h3>
            <p class="text-gray-600"><?= $row['category'] ?></p>
            <p class="text-gray-500 text-sm"><?= substr($row['description'],0,70) ?>...</p>
            <div class="mt-2 flex justify-between items-center text-sm text-gray-400">
                <span><?= date("d M Y", strtotime($row['created_at'])) ?></span>
                <a href="edit_business.php?id=<?= $row['id'] ?>" class="text-indigo-600 hover:underline">Edit</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
</body>
</html>
