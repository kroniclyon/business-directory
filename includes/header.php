<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once "db.php"; // database connection

// Check if admin is logged in
$isAdmin = isset($_SESSION['admin_username']);

// Fetch categories for navbar filter
$categories = [];
$catQuery = $conn->query("SELECT DISTINCT category FROM businesses WHERE category != '' ORDER BY category ASC");
while ($cat = $catQuery->fetch_assoc()) {
    $categories[] = $cat['category'];
}
?>

<nav class="bg-indigo-600 text-white shadow">
  <div class="container mx-auto flex justify-between items-center px-4 py-3">
    <a href="/index.php" class="text-xl font-bold">🌐 Business Directory</a>
    <div class="flex space-x-4 items-center">
      <a href="/submit_business.php" class="hover:underline">Submit Business</a>
      <a href="/contact.php" class="hover:underline">Contact</a>
      <?php if($isAdmin): ?>
        <a href="/admin/dashboard.php" class="hover:underline">Dashboard</a>
        <a href="/admin/logout.php" class="bg-white text-indigo-600 px-3 py-1 rounded hover:bg-indigo-100 transition">Logout</a>
      <?php else: ?>
        <a href="/admin/login.php" class="bg-white text-indigo-600 px-3 py-1 rounded hover:bg-indigo-100 transition">Admin</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
