<?php
session_start();
require_once "includes/db.php";

// Check if admin is logged in
$isAdmin = isset($_SESSION['admin_username']);

// Pagination setup
$limit = 6;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// Filters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter = isset($_GET['category']) ? trim($_GET['category']) : '';

// Base query
$sql = "SELECT * FROM businesses WHERE 1=1";
$countSql = "SELECT COUNT(*) as total FROM businesses WHERE 1=1";

if ($search !== '') {
    $safeSearch = $conn->real_escape_string($search);
    $sql .= " AND (name LIKE '%$safeSearch%' OR category LIKE '%$safeSearch%' OR description LIKE '%$safeSearch%')";
    $countSql .= " AND (name LIKE '%$safeSearch%' OR category LIKE '%$safeSearch%' OR description LIKE '%$safeSearch%')";
}

if ($filter !== '' && $filter !== 'all') {
    $safeFilter = $conn->real_escape_string($filter);
    $sql .= " AND category='$safeFilter'";
    $countSql .= " AND category='$safeFilter'";
}

// Pagination count
$totalRes = $conn->query($countSql);
$total = $totalRes->fetch_assoc()['total'];
$pages = ceil($total / $limit);

$sql .= " ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

// Fetch categories
$categories = [];
$catQuery = $conn->query("SELECT DISTINCT category FROM businesses WHERE category != '' ORDER BY category ASC");
while ($cat = $catQuery->fetch_assoc()) {
    $categories[] = $cat['category'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Business Directory</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
body { background: #f8fafc; font-family: 'Inter', sans-serif; }
.card { transition: all .3s ease; }
.card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); }
.fade-in { animation: fadeIn .6s ease; }
@keyframes fadeIn { from {opacity:0; transform:translateY(10px);} to {opacity:1; transform:translateY(0);} }
input:focus, select:focus { border-color: #6366f1; box-shadow: 0 0 5px #6366f1; }
.pagination .page-item.active .page-link { background-color: #4f46e5; border-color: #4f46e5; }
.pagination .page-link { color: #4f46e5; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="bg-indigo-600 text-white shadow">
  <div class="container mx-auto flex justify-between items-center px-4 py-3">
    <a href="index.php" class="text-xl font-bold">🌐 Business Directory</a>
    <div class="flex space-x-4 items-center">
      <a href="contact.php" class="hover:underline">Contact Us</a>
      <?php if($isAdmin): ?>
        <a href="admin/dashboard.php" class="hover:underline">Dashboard</a>
        <a href="admin/logout.php" class="bg-white text-indigo-600 px-3 py-1 rounded hover:bg-indigo-100 transition">Logout</a>
      <?php else: ?>
        <a href="admin/login.php" class="bg-white text-indigo-600 px-3 py-1 rounded hover:bg-indigo-100 transition">Admin</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- Search + Filter -->
<section class="container mx-auto mt-8 px-4">
  <div class="bg-white shadow-md rounded-xl p-4 md:p-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
      <input id="search" type="text" value="<?= htmlspecialchars($search) ?>" placeholder="🔍 Search by name or keyword..." class="form-control border p-2 rounded focus:ring-2 focus:ring-indigo-500">
      <select id="category" class="form-select border p-2 rounded focus:ring-2 focus:ring-indigo-500">
        <option value="all">All Categories</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= htmlspecialchars($cat) ?>" <?= ($filter == $cat) ? 'selected' : '' ?>><?= htmlspecialchars($cat) ?></option>
        <?php endforeach; ?>
      </select>
      <button id="filterBtn" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Filter</button>
    </div>
  </div>
</section>

<!-- Listings -->
<section class="container mx-auto mt-10 px-4 pb-12">
  <div id="business-list" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
      <div class="card bg-white rounded-lg shadow fade-in">
        <?php if ($row['image']): ?>
        <img src="<?= $row['image'] ?>" alt="<?= htmlspecialchars($row['name']) ?>" class="w-full h-48 object-cover rounded-t-lg">
        <?php else: ?>
        <div class="w-full h-48 bg-indigo-100 flex items-center justify-center text-indigo-500 font-bold text-xl rounded-t-lg">No Image</div>
        <?php endif; ?>
        <div class="p-4">
          <h3 class="text-lg font-semibold text-indigo-700"><?= htmlspecialchars($row['name']) ?></h3>
          <p class="text-sm text-gray-500"><?= htmlspecialchars($row['category']) ?></p>
          <p class="text-gray-600 text-sm mt-2"><?= substr(htmlspecialchars($row['description']), 0, 100) ?>...</p>
          <div class="mt-4 flex justify-between text-sm text-gray-500">
            <span><?= htmlspecialchars($row['address']) ?></span>
            <a href="view_business.php?id=<?= $row['id'] ?>" class="text-indigo-600 hover:underline">View</a>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="text-center text-gray-500 mt-20 col-span-3">
        <h3 class="text-2xl font-semibold mb-2">No businesses found 😕</h3>
        <p>Try adjusting your search or filter.</p>
      </div>
    <?php endif; ?>
  </div>

  <!-- Pagination -->
  <?php if ($pages > 1): ?>
  <div class="flex justify-center mt-10">
    <nav>
      <ul class="pagination">
        <?php for($i=1; $i<=$pages; $i++): ?>
        <li class="page-item <?= ($page==$i)?'active':'' ?>">
          <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($filter) ?>" class="page-link"><?= $i ?></a>
        </li>
        <?php endfor; ?>
      </ul>
    </nav>
  </div>
  <?php endif; ?>
</section>

<footer class="bg-indigo-700 text-white text-center py-4 mt-12">
  <p>&copy; <?= date('Y') ?> Business Directory — Crafted with ❤️ by Joshua</p>
</footer>

<!-- AJAX Live Search -->
<script>
$(document).ready(function() {
  function fetchBusinesses() {
    let search = $("#search").val();
    let category = $("#category").val();
    $.ajax({
      url: "fetch_businesses.php",
      method: "POST",
      data: { search: search, category: category },
      success: function(data) {
        $("#business-list").html(data);
      }
    });
  }

  $("#search, #category").on("input change", function() {
    fetchBusinesses();
  });

  $("#filterBtn").on("click", function(e) {
    e.preventDefault();
    fetchBusinesses();
  });
});
</script>
</body>
</html>
